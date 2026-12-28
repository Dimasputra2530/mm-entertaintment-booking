<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class SettingsManager extends Component
{
    public string $activeTab = 'account';
    public bool $showPasswordModal = false;
    public string $currentPassword = '';
    public string $newPassword = '';
    public string $newPassword_confirmation = '';
    public bool $showCurrentPassword = false;
    public bool $showNewPassword = false;
    public bool $showConfirmPassword = false;

    protected function changePasswordRules(): array
    {
        return [
            'currentPassword' => ['required', 'current_password'],
            'newPassword' => ['required', 'min:8', 'confirmed', 'different:currentPassword'],
            'newPassword_confirmation' => ['required'],
        ];
    }

    protected function changePasswordMessages(): array
    {
        return [
            'currentPassword.required' => 'Password saat ini harus diisi.',
            'currentPassword.current_password' => 'Password saat ini tidak valid.',
            'newPassword.required' => 'Password baru harus diisi.',
            'newPassword.min' => 'Password baru minimal 8 karakter.',
            'newPassword.confirmed' => 'Konfirmasi password tidak cocok.',
            'newPassword.different' => 'Password baru harus berbeda dari password saat ini.',
            'newPassword_confirmation.required' => 'Konfirmasi password harus diisi.',
        ];
    }

    public function openPasswordModal(): void
    {
        $this->reset(['currentPassword', 'newPassword', 'newPassword_confirmation', 'showCurrentPassword', 'showNewPassword', 'showConfirmPassword']);
        $this->showPasswordModal = true;
    }

    public function closePasswordModal(): void
    {
        $this->showPasswordModal = false;
        $this->reset(['currentPassword', 'newPassword', 'newPassword_confirmation', 'showCurrentPassword', 'showNewPassword', 'showConfirmPassword']);
    }

    public function changePassword(): void
    {
        $this->validate($this->changePasswordRules());

        $user = auth()->user();
        $user->update([
            'password' => Hash::make($this->newPassword),
        ]);

        $this->reset(['currentPassword', 'newPassword', 'newPassword_confirmation', 'showCurrentPassword', 'showNewPassword', 'showConfirmPassword']);
        $this->showPasswordModal = false;

        $this->dispatch('notify', type: 'success', message: 'Password berhasil diubah.');
    }

    public function toggleCurrentPassword(): void
    {
        $this->showCurrentPassword = !$this->showCurrentPassword;
    }

    public function toggleNewPassword(): void
    {
        $this->showNewPassword = !$this->showNewPassword;
    }

    public function toggleConfirmPassword(): void
    {
        $this->showConfirmPassword = !$this->showConfirmPassword;
    }

    public function render()
    {
        $currentUser = auth()->user();
        return view('livewire.admin.settings-manager', compact('currentUser'));
    }
}