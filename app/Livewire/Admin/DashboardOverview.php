<?php

namespace App\Livewire\Admin;

use App\Models\Booking;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class DashboardOverview extends Component
{
    use WithPagination;

    public ?Booking $selectedBooking = null;
    public bool $showDetailModal = false;

    public function openDetail(int $bookingId): void
    {
        $this->selectedBooking = Booking::with(['customer', 'room.category', 'details.package', 'payment'])->findOrFail($bookingId);
        $this->showDetailModal = true;
    }

    public function closeDetail(): void
    {
        $this->selectedBooking = null;
        $this->showDetailModal = false;
    }

    public function render()
    {
        $today = now()->startOfDay();
        $tomorrow = now()->addDay()->startOfDay();

        $totalRevenue = Booking::where('status', 'Dikonfirmasi')
            ->whereBetween('created_at', [$today, $tomorrow])
            ->sum('total_amount');

        $activeBookings = Booking::whereIn('status', ['Menunggu Pembayaran', 'Dikonfirmasi'])
            ->count();

        $occupiedUnits = Booking::where('status', 'Dikonfirmasi')
            ->count();
        $totalUnits = \App\Models\Room::count();
        $occupancyRate = $totalUnits ? round(($occupiedUnits / $totalUnits) * 100) : 0;

        $upcomingExpiring = Booking::where('status', 'Menunggu Pembayaran')
            ->where('expires_at', '<', now()->addMinutes(30))
            ->count();

        $recentBookings = Booking::with(['customer', 'room'])->latest()->take(5)->get();

        return view('livewire.admin.dashboard-overview', [
            'totalRevenue' => $totalRevenue,
            'activeBookings' => $activeBookings,
            'occupancyRate' => $occupancyRate,
            'upcomingExpiring' => $upcomingExpiring,
            'recentBookings' => $recentBookings,
        ]);
    }
}
