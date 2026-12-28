<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Livewire\Admin\NotificationBell;
use App\Models\User;
use App\Services\PushService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class NotificationBellTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_and_payment_notifications_are_saved_for_admins_and_shown_in_the_bell(): void
    {
        config([
            'services.webpush.enabled' => false,
            'services.webpush.public_key' => '',
        ]);

        $superAdmin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);
        $management = User::factory()->create(['role' => UserRole::MANAGEMENT]);
        $customer = User::factory()->create(['role' => UserRole::CUSTOMER]);
        $pushService = app(PushService::class);

        $pushService->sendNewBookingNotification('MM-BOOKING-1', 'Nama Pelanggan', 'Aula');
        $pushService->sendPaymentConfirmation('MM-BOOKING-1', 'Nama Pelanggan');

        $this->assertSame(2, $superAdmin->notifications()->count());
        $this->assertSame(2, $admin->notifications()->count());
        $this->assertSame(1, $management->notifications()->count());
        $this->assertSame(0, $customer->notifications()->count());

        $this->actingAs($admin);
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('admin.notification-bell');

        Livewire::test(NotificationBell::class)
            ->call('toggleDropdown')
            ->assertSee('Booking baru: MM-BOOKING-1')
            ->assertSee('Pembayaran terkonfirmasi: MM-BOOKING-1')
            ->assertSee('Tandai semua dibaca')
            ->call('markAllAsRead')
            ->assertDontSee('Tandai semua dibaca');

        $notification = $admin->notifications()->firstOrFail();
        Livewire::test(NotificationBell::class)
            ->call('openNotification', $notification->id)
            ->assertRedirect(route('admin.bookings'));

        $this->assertSame(0, $admin->unreadNotifications()->count());
    }
}
