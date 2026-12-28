<?php

namespace Tests\Feature;

use App\Enums\BookingScheme;
use App\Enums\UserRole;
use App\Livewire\Admin\RoomManager;
use App\Models\Room;
use App\Models\RoomCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminRoomManagerUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_room_thumbnail_upload_is_saved_to_public_storage(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => UserRole::ADMIN]));

        $category = RoomCategory::create([
            'name' => 'Meeting Room',
            'slug' => 'meeting-room',
            'scheme' => BookingScheme::PER_HOUR_BLOCK,
            'is_active' => true,
        ]);

        Livewire::test(RoomManager::class)
            ->call('create')
            ->set('name', 'Ruang Uji Upload')
            ->set('roomCategoryId', $category->id)
            ->set('thumbnail', UploadedFile::fake()->image('ruang.png')->size(1024))
            ->assertHasNoErrors()
            ->call('save')
            ->assertHasNoErrors();

        $room = Room::where('name', 'Ruang Uji Upload')->firstOrFail();

        Storage::disk('public')->assertExists($room->thumbnail);
    }
}
