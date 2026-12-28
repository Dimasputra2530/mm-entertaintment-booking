<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Models\Payment;
use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ExpirePendingBookingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $expiredBookings = Booking::where('status', BookingStatus::PENDING_PAYMENT->value)
            ->where('expires_at', '<', now())
            ->get();

        foreach ($expiredBookings as $booking) {
            $payment = $booking->payment;
            if ($payment && $payment->payment_status === PaymentStatus::UNPAID) {
                $booking->update(['status' => BookingStatus::EXPIRED->value]);
                $payment->update(['payment_status' => PaymentStatus::EXPIRED->value]);
                Log::info("Booking {$booking->booking_code} expired and slot released");
            }
        }
    }
}