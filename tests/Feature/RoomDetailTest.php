<?php

namespace Tests\Feature;

use App\Enums\BookingScheme;
use App\Livewire\User\RoomDetail;
use App\Models\Room;
use App\Models\RoomCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RoomDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_hourly_meeting_room_duration_updates_without_missing_property_error(): void
    {
        $category = RoomCategory::create([
            'name' => 'Meeting Room',
            'slug' => 'meeting-room',
            'scheme' => BookingScheme::PER_HOUR_BLOCK,
            'is_active' => true,
        ]);
        $room = Room::create([
            'room_category_id' => $category->id,
            'name' => 'Meeting Room Test',
            'code' => 'MR-HOUR-TEST',
            'capacity_max' => 20,
            'base_price' => 500000,
            'is_active' => true,
        ]);

        Livewire::test(RoomDetail::class, ['room' => $room])
            ->set('selectedSession', 'hourly')
            ->set('hourCount', 3)
            ->assertSet('hourCount', 3)
            ->assertSee('Rp 1.500.000');
    }

    public function test_guest_is_redirected_to_login_before_booking_form_and_keeps_schedule_draft(): void
    {
        $category = RoomCategory::create([
            'name' => 'Meeting Room',
            'slug' => 'meeting-room',
            'scheme' => BookingScheme::PER_HOUR_BLOCK,
            'is_active' => true,
        ]);
        $room = Room::create([
            'room_category_id' => $category->id,
            'name' => 'Meeting Room Test',
            'code' => 'MR-GUEST-FORM',
            'capacity_max' => 20,
            'base_price' => 500000,
            'is_active' => true,
        ]);
        $formUrl = route('booking.form', $room);

        Livewire::test(RoomDetail::class, ['room' => $room])
            ->call('proceedToForm')
            ->assertRedirect(route('login'));

        $this->assertSame($formUrl, session('url.intended'));
        $this->assertSame($room->id, session('booking_draft.room_id'));
    }
}
