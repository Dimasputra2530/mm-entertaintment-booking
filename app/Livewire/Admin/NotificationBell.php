<?php

namespace App\Livewire\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class NotificationBell extends Component
{
    public bool $isOpen = false;

    public function toggleDropdown(): void
    {
        $this->isOpen = ! $this->isOpen;
    }

    public function markAllAsRead(): void
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);
    }

    public function openNotification(string $notificationId): RedirectResponse
    {
        auth()->user()->notifications()->findOrFail($notificationId)->markAsRead();

        return redirect()->route('admin.bookings');
    }

    public function render(): View
    {
        $user = auth()->user();

        return view('livewire.admin.notification-bell', [
            'notifications' => $user->notifications()->latest()->limit(8)->get(),
            'unreadCount' => $user->unreadNotifications()->count(),
        ]);
    }
}
