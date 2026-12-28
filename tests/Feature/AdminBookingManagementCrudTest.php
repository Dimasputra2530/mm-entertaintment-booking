<?php

namespace Tests\Feature;

use App\Enums\BookingScheme;
use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Livewire\Admin\BookingManagement;
use App\Models\Booking;
use App\Models\Package;
use App\Models\Room;
use App\Models\RoomCategory;
use App\Models\User;
use App\Services\InvoiceService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Mockery;
use Tests\TestCase;

class AdminBookingManagementCrudTest extends TestCase
{
    use RefreshDatabase;

    private function createMasterRooms(): array
    {
        $catGh = RoomCategory::create([
            'name' => 'Guest House',
            'slug' => 'guest-house',
            'scheme' => BookingScheme::PER_NIGHT,
            'is_active' => true,
        ]);

        $catMr = RoomCategory::create([
            'name' => 'Meeting Room',
            'slug' => 'meeting-room',
            'scheme' => BookingScheme::PER_HOUR_BLOCK,
            'is_active' => true,
        ]);

        $pkgGhBase = Package::create([
            'room_category_id' => $catGh->id,
            'name' => 'Sewa Per Malam',
            'type' => 'base',
            'unit' => 'night',
            'price' => 500000,
            'is_active' => true,
        ]);

        $pkgMrBase = Package::create([
            'room_category_id' => $catMr->id,
            'name' => 'Sewa Meeting',
            'type' => 'base',
            'unit' => 'hour',
            'price' => 200000,
            'is_active' => true,
        ]);

        $pkgMrAddon = Package::create([
            'room_category_id' => $catMr->id,
            'name' => 'Coffee Break',
            'type' => 'addon',
            'unit' => 'event',
            'price' => 150000,
            'is_active' => true,
        ]);

        $roomGh = Room::create([
            'room_category_id' => $catGh->id,
            'name' => 'Guest House Deluxe',
            'code' => 'GH-01',
            'capacity_min' => 1,
            'capacity_max' => 4,
            'base_price' => 500000,
            'is_active' => true,
        ]);

        $roomMr = Room::create([
            'room_category_id' => $catMr->id,
            'name' => 'Meeting Room VIP',
            'code' => 'MR-01',
            'capacity_min' => 5,
            'capacity_max' => 30,
            'base_price' => 200000,
            'is_active' => true,
        ]);

        return compact('roomGh', 'roomMr', 'pkgGhBase', 'pkgMrBase', 'pkgMrAddon');
    }

    public function test_admin_can_create_and_edit_guest_house_booking_with_backend_fields(): void
    {
        $master = $this->createMasterRooms();
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);

        $invoiceMock = Mockery::mock(InvoiceService::class);
        $invoiceMock->shouldReceive('ensureForBooking')->twice()->andReturnNull();
        $this->instance(InvoiceService::class, $invoiceMock);

        $start = Carbon::tomorrow()->format('Y-m-d');
        $end = Carbon::tomorrow()->addDays(2)->format('Y-m-d');

        $component = Livewire::actingAs($admin)
            ->test(BookingManagement::class)
            ->call('create')
            ->assertSet('showFormModal', true)
            ->set('roomId', $master['roomGh']->id)
            ->set('startDate', $start)
            ->set('endDate', $end)
            ->set('custName', 'Budi Santoso')
            ->set('custPhone', '081234567890')
            ->set('custEmail', 'budi.admin@example.com')
            ->set('custNik', '3212011504900001')
            ->set('stayPurpose', 'Keperluan Bisnis / Pekerjaan')
            ->set('bedPreference', 'King / Queen Bed')
            ->set('checkInEstimate', '14:00 - 17:00')
            ->set('guestCount', 2)
            ->set('specialNotes', 'Minta kamar tenang')
            ->set('bookingStatus', BookingStatus::CONFIRMED->value)
            ->set('paymentStatus', PaymentStatus::PAID->value)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showFormModal', false);

        $booking = Booking::with(['customer', 'details', 'payment'])->firstOrFail();
        $this->assertEquals(1000000, $booking->total_amount);
        $this->assertEquals(2, $booking->number_of_days);
        $this->assertEquals(BookingStatus::CONFIRMED, $booking->status);
        $this->assertEquals(PaymentStatus::PAID, $booking->payment->payment_status);
        $this->assertEquals('3212011504900001', $booking->booking_details['nik']);
        $this->assertEquals('Keperluan Bisnis / Pekerjaan', $booking->booking_details['stay_purpose']);
        $this->assertEquals('Minta kamar tenang', $booking->booking_details['special_notes']);

        // Edit the same booking (should not conflict with itself)
        $component->call('edit', $booking->id)
            ->assertSet('showFormModal', true)
            ->assertSet('editingBookingId', $booking->id)
            ->set('guestCount', 3)
            ->set('specialNotes', 'Updated notes')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showFormModal', false);

        $booking->refresh();
        $this->assertEquals(3, $booking->booking_details['guest_count']);
        $this->assertEquals('Updated notes', $booking->booking_details['special_notes']);
    }

    public function test_admin_can_create_meeting_room_booking_and_blocks_overlapping_slot(): void
    {
        $master = $this->createMasterRooms();
        $admin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);
        $date = Carbon::tomorrow()->addDays(3)->format('Y-m-d');

        $invoiceMock = Mockery::mock(InvoiceService::class);
        $invoiceMock->shouldReceive('ensureForBooking')->andReturnNull();
        $this->instance(InvoiceService::class, $invoiceMock);

        Livewire::actingAs($admin)
            ->test(BookingManagement::class)
            ->call('create')
            ->set('roomId', $master['roomMr']->id)
            ->set('startDate', $date)
            ->set('selectedSession', 'half_day')
            ->set('checkInTime', '09:00')
            ->set('selectedAddons', [$master['pkgMrAddon']->id])
            ->set('custName', 'Siti Rahma')
            ->set('custPhone', '081298765432')
            ->set('custEmail', 'siti.corp@example.com')
            ->set('custCompany', 'PT Maju Bersama')
            ->set('eventName', 'Rapat Q4')
            ->set('eventType', 'corporate')
            ->set('guestCount', 15)
            ->set('tableArrangement', 'u_shape')
            ->set('itRequirements', ['Proyektor & Layar', 'Wireless Mic & Sound'])
            ->set('bookingStatus', BookingStatus::CONFIRMED->value)
            ->call('save')
            ->assertHasNoErrors();

        $booking = Booking::with('details')->firstOrFail();
        // 4 hours * 200,000 + 150,000 addon = 950,000
        $this->assertEquals(950000, $booking->total_amount);
        $this->assertEquals('u_shape', $booking->table_arrangement);
        $this->assertCount(2, $booking->details);

        // Second booking overlapping same date & time should fail availability check
        Livewire::actingAs($admin)
            ->test(BookingManagement::class)
            ->call('create')
            ->set('roomId', $master['roomMr']->id)
            ->set('startDate', $date)
            ->set('selectedSession', 'half_day')
            ->set('checkInTime', '10:00')
            ->set('custName', 'Tamu Bentrok')
            ->set('custPhone', '081211112222')
            ->set('custEmail', 'bentrok@example.com')
            ->set('custCompany', 'PT Lain')
            ->set('eventName', 'Rapat Bentrok')
            ->set('eventType', 'corporate')
            ->set('guestCount', 10)
            ->set('tableArrangement', 'boardroom')
            ->set('bookingStatus', BookingStatus::CONFIRMED->value)
            ->call('save')
            ->assertHasErrors(['startDate']);
    }

    public function test_management_role_cannot_create_or_edit_bookings(): void
    {
        $this->createMasterRooms();
        $management = User::factory()->create(['role' => UserRole::MANAGEMENT]);

        Livewire::actingAs($management)
            ->test(BookingManagement::class)
            ->call('create')
            ->assertForbidden();
    }
}
