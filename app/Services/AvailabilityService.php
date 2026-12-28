<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Room;
use App\Models\ScheduleBlock;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AvailabilityService
{
    public function isAvailable(int $roomId, Carbon $startAt, Carbon $endAt, ?int $ignoreBookingId = null): bool
    {
        return $this->getConflicts($roomId, $startAt, $endAt, $ignoreBookingId)->isEmpty();
    }

    public function getConflicts(int $roomId, Carbon $startAt, Carbon $endAt, ?int $ignoreBookingId = null): Collection
    {
        $conflicts = collect();

        $bookingConflicts = Booking::where('room_id', $roomId)
            ->when($ignoreBookingId, fn ($q) => $q->where('id', '!=', $ignoreBookingId))
            ->where(function ($q) {
                $q->where('status', 'Dikonfirmasi')
                    ->orWhere(function ($q2) {
                        $q2->where('status', 'Menunggu Pembayaran')
                            ->where('expires_at', '>', now());
                    });
            })
            ->where(function ($q) use ($startAt, $endAt) {
                // Half-open interval [start, end)
                $q->where('check_in_at', '<', $endAt)
                    ->where('check_out_at', '>', $startAt);
            })
            ->get();

        $blockConflicts = ScheduleBlock::where('room_id', $roomId)
            ->where(function ($q) use ($startAt, $endAt) {
                $q->where('start_at', '<', $endAt)
                    ->where('end_at', '>', $startAt);
            })
            ->get();

        return $conflicts->merge($bookingConflicts)->merge($blockConflicts);
    }

    public function getAvailableRooms(int $categoryId, Carbon $startAt, Carbon $endAt): Collection
    {
        return Room::where('room_category_id', $categoryId)
            ->where('is_active', true)
            ->whereDoesntHave('bookings', function ($q) use ($startAt, $endAt) {
                $q->where(function ($q2) {
                    $q2->where('status', 'Dikonfirmasi')
                        ->orWhere(function ($q3) {
                            $q3->where('status', 'Menunggu Pembayaran')
                                ->where('expires_at', '>', now());
                        });
                })
                ->where('check_in_at', '<', $endAt)
                ->where('check_out_at', '>', $startAt);
            })
            ->whereDoesntHave('scheduleBlocks', function ($q) use ($startAt, $endAt) {
                $q->where('start_at', '<', $endAt)
                    ->where('end_at', '>', $startAt);
            })
            ->get();
    }

    public function getBookedSlots(int $roomId, Carbon $startDate, Carbon $endDate): array
    {
        $bookings = Booking::where('room_id', $roomId)
            ->where(function ($q) {
                $q->where('status', 'Dikonfirmasi')
                    ->orWhere(function ($q2) {
                        $q2->where('status', 'Menunggu Pembayaran')
                            ->where('expires_at', '>', now());
                    });
            })
            ->where('check_in_at', '<', $endDate)
            ->where('check_out_at', '>', $startDate)
            ->get();

        $blocks = ScheduleBlock::where('room_id', $roomId)
            ->where('start_at', '<', $endDate)
            ->where('end_at', '>', $startDate)
            ->get();

        return [
            'bookings' => $bookings,
            'blocks' => $blocks,
        ];
    }
}