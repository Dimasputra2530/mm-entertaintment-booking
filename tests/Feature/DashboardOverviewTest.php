<?php

namespace Tests\Feature;

use App\Enums\BookingScheme;
use App\Enums\BookingStatus;
use App\Livewire\Admin\DashboardOverview;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Room;
use App\Models\RoomCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardOverviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_recent_booking_detail_can_be_opened_and_closed(): void
    {
        $category = RoomCategory::create([
            'name' => 'Guest House',
            'slug' => 'guest-house',
            'scheme' => BookingScheme::PER_NIGHT,
            'is_active' => true,
        ]);
        $room = Room::create([
            'room_category_id' => $category->id,
            'name' => 'Guest House Test',
            'code' => 'GH-TEST',
            'capacity_max' => 2,
            'base_price' => 500000,
            'is_active' => true,
        ]);
        $customer = Customer::create([
            'name' => 'Pelanggan Test',
            'email' => 'pelanggan@example.com',
        ]);
        $booking = Booking::create([
            'booking_code' => 'BOOKING-TEST',
            'customer_id' => $customer->id,
            'room_id' => $room->id,
            'status' => BookingStatus::PENDING_PAYMENT,
            'total_amount' => 500000,
            'expires_at' => now()->addHour(),
        ]);

        Livewire::test(DashboardOverview::class)
            ->call('openDetail', $booking->id)
            ->assertSet('showDetailModal', true)
            ->assertSee('Detail Booking')
            ->assertSee('Dibuat Pada')
            ->assertSee('Pelanggan Test')
            ->call('closeDetail')
            ->assertSet('showDetailModal', false)
            ->assertDontSee('Dibuat Pada');
    }
}
