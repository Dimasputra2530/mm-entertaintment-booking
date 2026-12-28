<?php

namespace App\Livewire\User;

use App\Models\Customer;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class CustomerProfile extends Component
{
    use WithPagination;

    #[Url(as: 'open-review')]
    public ?int $openReviewBookingId = null;
    public bool $showPasswordModal = false;
    public string $currentPassword = '';
    public string $newPassword = '';
    public string $newPassword_confirmation = '';

    public function openReviewModal(int $bookingId, int $roomId): void
    {
        $this->dispatch('open-review-modal', bookingId: $bookingId, roomId: $roomId);
    }

    public function openPasswordModal(): void
    {
        $this->reset(['currentPassword', 'newPassword', 'newPassword_confirmation']);
        $this->resetValidation();
        $this->showPasswordModal = true;
    }

    public function closePasswordModal(): void
    {
        $this->showPasswordModal = false;
        $this->reset(['currentPassword', 'newPassword', 'newPassword_confirmation']);
        $this->resetValidation();
    }

    public function changePassword(): void
    {
        $this->validate([
            'currentPassword' => ['required', 'current_password'],
            'newPassword' => ['required', 'min:8', 'confirmed', 'different:currentPassword'],
            'newPassword_confirmation' => ['required'],
        ], [
            'currentPassword.required' => 'Password saat ini harus diisi.',
            'currentPassword.current_password' => 'Password saat ini tidak valid.',
            'newPassword.required' => 'Password baru harus diisi.',
            'newPassword.min' => 'Password baru minimal 8 karakter.',
            'newPassword.confirmed' => 'Konfirmasi password tidak cocok.',
            'newPassword.different' => 'Password baru harus berbeda dari password saat ini.',
            'newPassword_confirmation.required' => 'Konfirmasi password harus diisi.',
        ]);

        auth()->user()->update(['password' => Hash::make($this->newPassword)]);
        $this->closePasswordModal();
        $this->dispatch('notify', type: 'success', message: 'Password berhasil diubah.');
    }

    public function render()
    {
        $user = auth()->user();
        $customer = $user->customer;

        if (! $customer) {
            $customer = Customer::where('email', $user->email)
                ->whereNull('user_id')
                ->first();
        }

        $bookings = $customer
            ? $customer->bookings()
                ->with(['room.category', 'payment', 'details.package', 'review'])
                ->latest()
                ->paginate(10)
            : null;

        return view('livewire.user.customer-profile', [
            'user' => $user,
            'customer' => $customer,
            'bookings' => $bookings,
        ]);
    }
}