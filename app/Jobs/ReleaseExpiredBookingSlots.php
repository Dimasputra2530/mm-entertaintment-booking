<?php

namespace App\Jobs;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ReleaseExpiredBookingSlots implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        try {
            $expiredBookings = Booking::where('status', 'Menunggu Pembayaran')
                ->where('expires_at', '<', now())
                ->get();

            foreach ($expiredBookings as $booking) {
                $booking->update(['status' => 'Kedaluwarsa']);
                $booking->statusHistories()->create([
                    'from_status' => 'Menunggu Pembayaran',
                    'to_status' => 'Kedaluwarsa',
                    'reason' => 'Payment timeout - slot automatically released',
                ]);

                Log::info("[SlotRelease] Booking {$booking->booking_code} expired and released");
            }

            Log::info("[SlotRelease] Released {$expiredBookings->count()} expired bookings");
        } catch (\Throwable $e) {
            Log::error("[SlotRelease] Error releasing expired bookings: " . $e->getMessage());
        }
    }
}
