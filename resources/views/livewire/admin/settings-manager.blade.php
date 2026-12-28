<div class="space-y-6">

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl sm:text-2xl font-bold shrink-0">
                    {{ strtoupper(substr($currentUser->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <h3 class="text-base sm:text-lg font-bold text-mm-navy truncate">{{ $currentUser->name }}</h3>
                    <p class="text-xs sm:text-sm text-slate-500 break-all">{{ $currentUser->email }}</p>
                    <div class="flex flex-wrap items-center gap-2 mt-1.5">
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $currentUser->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ $currentUser->role->label() ?? ucfirst($currentUser->role->value) }}
                        </span>
                        <span class="text-xs text-slate-400">ID: #{{ $currentUser->id }}</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <button
                    wire:click="openPasswordModal"
                    class="w-full sm:w-auto justify-center px-4 py-2.5 bg-mm-blue hover:bg-mm-navy text-white text-sm font-semibold rounded-xl transition-colors flex items-center gap-2"
                >
                    <i class="fa-solid fa-lock"></i> Ubah Password
                </button>
            </div>
        </div>

        <div class="mt-6 pt-6 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">

            <div class="bg-slate-50 rounded-xl p-3">
                <p class="text-slate-400 text-xs">Dibuat Pada</p>
                <p class="font-medium text-slate-700">{{ $currentUser->created_at->format('d M Y') }}</p>
            </div>
            <div class="bg-slate-50 rounded-xl p-3">
                <p class="text-slate-400 text-xs">Status</p>
                <p class="font-medium text-slate-700">{{ $currentUser->is_active ? 'Aktif' : 'Nonaktif' }}</p>
            </div>
        </div>
    </div>

    @if($showPasswordModal)
    <div wire:ignore.self class="fixed inset-0 !mt-0 z-50 flex items-center justify-center p-3 sm:p-5 bg-slate-900/55 backdrop-blur-sm" wire:click="closePasswordModal">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full max-h-[90vh] overflow-y-auto" wire:click="$event.stopPropagation()">
            <div class="p-4 sm:p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-lg font-bold text-mm-navy">Ubah Password</h3>
                <button wire:click="closePasswordModal" class="text-slate-400 hover:text-slate-600 text-xl p-1">&times;</button>
            </div>
            <div class="p-4 sm:p-6 space-y-4">
                <div>
                    <label for="currentPassword" class="block text-xs font-medium text-slate-600 mb-1">Password Saat Ini</label>
                    <div class="relative">
                        <input
                            type="{{ $showCurrentPassword ? 'text' : 'password' }}"
                            wire:model="currentPassword"
                            id="currentPassword"
                            autocomplete="current-password"
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition pr-12"
                            placeholder="Masukkan password saat ini">
                        <button
                            type="button"
                            wire:click="toggleCurrentPassword"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                            aria-label="Toggle password visibility"
                        >
                            <i class="fa-solid fa-{{ $showCurrentPassword ? 'eye-slash' : 'eye' }}"></i>
                        </button>
                    </div>
                    @error('currentPassword')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="newPassword" class="block text-xs font-medium text-slate-600 mb-1">Password Baru</label>
                    <div class="relative">
                        <input
                            type="{{ $showNewPassword ? 'text' : 'password' }}"
                            wire:model="newPassword"
                            id="newPassword"
                            autocomplete="new-password"
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition pr-12"
                            placeholder="Minimal 8 karakter">
                        <button
                            type="button"
                            wire:click="toggleNewPassword"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                            aria-label="Toggle password visibility"
                        >
                            <i class="fa-solid fa-{{ $showNewPassword ? 'eye-slash' : 'eye' }}"></i>
                        </button>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">Minimal 8 karakter, berbeda dari password lama</p>
                    @error('newPassword')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="newPasswordConfirmation" class="block text-xs font-medium text-slate-600 mb-1">Konfirmasi Password Baru</label>
                    <div class="relative">
                        <input
                            type="{{ $showConfirmPassword ? 'text' : 'password' }}"
                            wire:model="newPassword_confirmation"
                            id="newPasswordConfirmation"
                            autocomplete="new-password"
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-mm-blue/20 focus:border-mm-blue transition pr-12"
                            placeholder="Ulangi password baru">
                        <button
                            type="button"
                            wire:click="toggleConfirmPassword"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                            aria-label="Toggle password visibility"
                        >
                            <i class="fa-solid fa-{{ $showConfirmPassword ? 'eye-slash' : 'eye' }}"></i>
                        </button>
                    </div>
                    @error('newPassword_confirmation')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 sm:gap-3 pt-4 border-t border-slate-100">
                    <button
                        wire:click="closePasswordModal"
                        class="w-full sm:w-auto px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-colors"
                    >
                        Batal
                    </button>
                    <button
                        wire:click="changePassword"
                        wire:loading.attr="disabled"
                        class="w-full sm:w-auto justify-center px-4 py-2 bg-mm-blue hover:bg-mm-navy text-white text-sm font-bold rounded-xl transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
                    >
                        <span wire:loading.remove>Simpan Perubahan</span>
                        <span wire:loading class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            Menyimpan...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    @push('scripts')
    <script>
        window.addEventListener('notify', event => {
            const { type, message } = event.detail;
            if (window.Livewire && Livewire.on) {
                Livewire.on('notify', ({ type, message }) => {
                    showToast(message, type);
                });
            }
        });

        Livewire.on('notify', ({ type, message }) => {
            showToast(message, type);
        });
    </script>
    @endpush
</div>
