<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Notifications\BookingCreatedReceipt;
use App\Notifications\BookingConfirmedTicket;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingService
{
    public function createBooking(array $data): Booking
    {
        return DB::transaction(function () use ($data) {
            // Prevent concurrent bookings for the same room.
            $room = Room::where('id', $data['room_id'])->lockForUpdate()->firstOrFail();

            $available = app(AvailabilityService::class)->isAvailable(
                $room->id,
                $data['start_at'],
                $data['end_at']
            );
            if (! $available) {
                throw new \Exception('Slot already booked');
            }

            $holdMinutes = config('booking.hold_duration_minutes', 15);
            $booking = Booking::create([
                'booking_code' => $data['booking_code'] ?? ('MM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5))),
                'customer_id' => $data['customer_id'],
                'room_id' => $room->id,
                'status' => BookingStatus::PENDING_PAYMENT,
                'total_amount' => $data['total_amount'],
                'down_payment' => $data['down_payment'] ?? null,
                'remaining_amount' => $data['remaining_amount'] ?? null,
                'notes' => $data['notes'] ?? null,
                'expires_at' => now()->addMinutes($holdMinutes),
                'check_in_at' => $data['check_in_at'] ?? null,
                'check_out_at' => $data['check_out_at'] ?? null,
                'start_date' => $data['start_date'] ?? null,
                'end_date' => $data['end_date'] ?? null,
                'session_type' => $data['session_type'] ?? null,
                'duration_hours' => $data['duration_hours'] ?? null,
                'table_arrangement' => $data['table_arrangement'] ?? null,
                'number_of_days' => $data['number_of_days'] ?? null,
                'booking_details' => $data['booking_details'] ?? null,
            ]);

            foreach ($data['packages'] as $pkg) {
                $booking->details()->create([
                    'package_id' => $pkg['package_id'],
                    'item_type' => $pkg['item_type'] ?? 'package',
                    'unit_price' => $pkg['unit_price'],
                    'quantity' => $pkg['quantity'],
                    'subtotal' => $pkg['subtotal'],
                    'time_slot_label' => $pkg['time_slot_label'] ?? null,
                ]);
            }

            Payment::create([
                'booking_id' => $booking->id,
                'order_id' => 'ORD-' . strtoupper(Str::random(8)),
                'amount' => $booking->total_amount,
                'payment_type' => 'midtrans',
                'payment_status' => \App\Enums\PaymentStatus::UNPAID,
            ]);

            $booking->customer->user?->notify(new BookingCreatedReceipt($booking));

            app(PushService::class)->sendNewBookingNotification(
                $booking->booking_code,
                $booking->customer->name,
                $booking->room->name
            );

            return $booking;
        });
    }

    public function confirmPayment(string $orderId, array $midtransPayload): Booking
    {
        $booking = DB::transaction(function () use ($orderId, $midtransPayload) {
            $payment = Payment::where('order_id', $orderId)->firstOrFail();
            $booking = $payment->booking;

            if ($payment->payment_status === \App\Enums\PaymentStatus::PAID && $booking->status === BookingStatus::CONFIRMED) {
                return $booking; // idempotent
            }

            $payment->update([
                'payment_status' => \App\Enums\PaymentStatus::PAID,
                'payment_details_json' => array_merge($payment->payment_details_json ?? [], $midtransPayload),
                'paid_at' => now(),
            ]);

            $booking->update([
                'status' => BookingStatus::CONFIRMED,
                'check_in_at' => $midtransPayload['check_in_at'] ?? $booking->check_in_at,
                'check_out_at' => $midtransPayload['check_out_at'] ?? $booking->check_out_at,
            ]);

            $booking->customer->user?->notify(new BookingConfirmedTicket($booking));

            app(PushService::class)->sendPaymentConfirmation(
                $booking->booking_code,
                $booking->customer->name
            );

            return $booking;
        });

        app(InvoiceService::class)->ensureForBooking($booking);

        return $booking;
    }
}
