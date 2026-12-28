<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-mm-blue">Akun Pelanggan</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-mm-navy mt-1">Profil Saya</h1>
        </div>
        <a href="{{ route('booking.catalog') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-mm-navy hover:bg-mm-blue text-white text-sm font-bold rounded-xl transition-colors">
            <i class="fa-solid fa-plus"></i>
            <span>Booking Baru</span>
        </a>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 mb-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
            <div class="flex min-w-0 items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-mm-blue flex items-center justify-center shrink-0">
                    <i class="fa-regular fa-user text-lg"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <h2 class="text-lg font-bold text-mm-navy break-words">{{ $user->name }}</h2>
                    <p class="text-sm text-slate-500 break-all">{{ $user->email }}</p>
                    @if ($user->phone)
                        <p class="text-sm text-slate-500 mt-1">{{ $user->phone }}</p>
                    @endif
                </div>
            </div>
            <button wire:click="openPasswordModal"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-100 px-3 py-2.5 text-xs font-bold text-mm-navy hover:bg-slate-200 sm:ml-auto sm:w-auto sm:shrink-0">
                <i class="fa-solid fa-lock mr-1"></i> Ganti Password
            </button>
        </div>
    </div>

    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between mb-4">
        <div>
            <h2 class="text-lg font-extrabold text-mm-navy">Booking Saya</h2>
            <p class="text-xs text-slate-500 mt-1">Riwayat reservasi yang dibuat menggunakan akun ini.</p>
        </div>
        @if ($bookings)
            <span class="inline-flex self-start whitespace-nowrap rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 sm:self-auto">
                {{ $bookings->total() }} reservasi
            </span>
        @endif
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
        @if (!$customer)
            <div class="px-5 py-12 text-center">
                <i class="fa-regular fa-calendar-xmark text-3xl text-slate-300"></i>
                <p class="font-bold text-slate-700 mt-3">Belum ada riwayat booking</p>
                <p class="text-sm text-slate-500 mt-1">Booking Anda akan muncul di sini setelah reservasi dibuat.</p>
            </div>
        @else
            <div
                class="hidden lg:grid grid-cols-[1.2fr_1.2fr_1fr_auto] gap-4 px-5 py-3 bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                <span>Reservasi</span>
                <span>Jadwal</span>
                <span>Status</span>
                <span class="text-right">Total</span>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($bookings as $booking)
                    @php
                        $startAt = $booking->check_in_at ?? $booking->start_date;
                        $endAt = $booking->check_out_at ?? $booking->end_date;
                    @endphp
                    <article
                        class="grid grid-cols-1 items-start gap-4 px-4 py-4 sm:px-5 lg:grid-cols-[1.2fr_1.2fr_1fr_auto] lg:items-center">
                        <div class="min-w-0">
                            <p class="font-mono text-xs font-bold text-mm-blue">{{ $booking->booking_code }}</p>
                            <h3 class="font-bold text-sm text-mm-navy mt-1 break-words">{{ $booking->room->name }}</h3>
                            <p class="text-xs text-slate-500">{{ $booking->room->category->name }}</p>
                            @if ($booking->review)
                                <div class="mt-3 rounded-xl bg-slate-50 px-3 py-2.5">
                                    <div class="flex flex-wrap items-center gap-1" aria-label="Rating {{ $booking->review->rating }} dari 5">
                                        @for ($star = 1; $star <= 5; $star++)
                                            <i class="fa-solid fa-star text-[10px] {{ $star <= $booking->review->rating ? 'text-amber-400' : 'text-slate-200' }}"></i>
                                        @endfor
                                        <span class="ml-1 text-[10px] font-semibold text-slate-500 break-words">
                                            {{ $booking->review->is_published ? 'Ulasan dipublikasikan' : 'Ulasan menunggu moderasi' }}
                                        </span>
                                    </div>
                                    @if ($booking->review->comment)
                                        <p class="mt-1.5 break-words text-xs text-slate-600">{{ $booking->review->comment }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                        <div class="min-w-0 text-sm text-slate-700">
                            @if ($startAt)
                                <p class="font-medium">
                                    <span>{{ $startAt->format('d M Y') }}</span>
                                    @if ($endAt && $endAt->format('Y-m-d') !== $startAt->format('Y-m-d'))
                                        <span class="text-slate-400">&ndash;</span>
                                        <span>{{ $endAt->format('d M Y') }}</span>
                                    @endif
                                </p>
                                @if ($booking->check_in_at)
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $booking->check_in_at->format('H:i') }}&ndash;{{ $booking->check_out_at?->format('H:i') ?? '-' }}
                                        WIB</p>
                                @endif
                            @else
                                <span class="text-slate-400">Jadwal belum tersedia</span>
                            @endif
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span @class([
                                'inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold',
                                $booking->status->badgeClass(),
                            ])>
                                {{ $booking->status->label() }}
                            </span>
                            @if ($booking->payment)
                                <span
                                    class="text-[11px] {{ $booking->payment->payment_status->badgeClass() }} px-2.5 py-1 rounded-full font-bold">
                                    {{ $booking->payment->payment_status->label() }}
                                </span>
                            @endif
                        </div>
                        <div class="min-w-0 border-t border-slate-100 pt-3 lg:w-auto lg:border-0 lg:pt-0">
                            <div class="flex items-center justify-between gap-3 lg:justify-end">
                                <span class="text-xs font-semibold text-slate-500 lg:hidden">Total</span>
                                <span class="whitespace-nowrap text-base font-extrabold text-mm-navy">
                                    Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                                </span>
                            </div>
                            @if ($booking->payment?->payment_status === \App\Enums\PaymentStatus::PAID)
                                <div class="mt-3 grid grid-cols-2 gap-2 lg:flex lg:justify-end">
                                    <a href="{{ route('invoice.view', $booking) }}" target="_blank" rel="noopener"
                                        class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-blue-100 bg-blue-50 px-2.5 py-2 text-center text-[11px] font-bold leading-tight text-mm-navy transition-colors hover:bg-blue-100 lg:rounded-full lg:py-1.5">
                                        <i class="fa-solid fa-eye text-[10px]"></i>
                                        Lihat Invoice
                                    </a>
                                    <a href="{{ route('invoice.download', $booking) }}"
                                        class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-blue-600 px-2.5 py-2 text-center text-[11px] font-bold leading-tight text-white transition-colors hover:bg-blue-700 lg:rounded-full lg:py-1.5">
                                        <i class="fa-solid fa-download text-[10px]"></i>
                                        Download Invoice
                                    </a>
                                </div>
                            @elseif ($booking->payment?->payment_status === \App\Enums\PaymentStatus::UNPAID)
                                <div class="mt-3">
                                    <a href="{{ route('payment.status', $booking->booking_code) }}"
                                        class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-mm-blue px-3 py-2 text-[11px] font-bold text-white transition-colors hover:bg-mm-navy lg:w-auto lg:rounded-full lg:py-1.5">
                                        <i class="fa-solid fa-credit-card text-[10px]"></i>
                                        Bayar Lagi
                                    </a>
                                </div>
                            @endif
                            @if ($booking->payment?->payment_status === \App\Enums\PaymentStatus::PAID && ! $booking->hasReview())
                                <button wire:click="openReviewModal({{ $booking->id }}, {{ $booking->room_id }})"
                                    class="mt-2 inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-emerald-500 px-3 py-2 text-[11px] font-bold text-white transition-colors hover:bg-emerald-600 lg:ml-auto lg:w-auto lg:rounded-full lg:py-1.5">
                                    <i class="fa-solid fa-star text-[10px]"></i>
                                    Isi Ulasan
                                </button>
                            @elseif ($booking->hasReview())
                                <span class="mt-2 inline-flex w-full items-center justify-center gap-1 rounded-xl bg-amber-50 px-3 py-2 text-[11px] font-bold text-amber-700 lg:ml-auto lg:w-auto lg:rounded-full lg:py-1.5">
                                    <i class="fa-solid fa-check-circle text-[10px]"></i>
                                    Sudah Diulas
                                </span>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="px-5 py-12 text-center">
                        <i class="fa-regular fa-calendar-xmark text-3xl text-slate-300"></i>
                        <p class="font-bold text-slate-700 mt-3">Belum ada riwayat booking</p>
                        <p class="text-sm text-slate-500 mt-1">Booking Anda akan muncul di sini setelah reservasi
                            dibuat.</p>
                    </div>
                @endforelse
            </div>

            @if ($bookings->hasPages())
                <div class="px-5 py-3 border-t border-slate-100">{{ $bookings->links() }}</div>
            @endif
        @endif
    </div>

    <livewire:user.submit-review :booking-id="$openReviewBookingId ?? 0" key="submit-review-modal" />

    @if ($showPasswordModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm px-4"
            wire:click="closePasswordModal">
            <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6" wire:click.stop>
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-lg font-bold text-mm-navy">Ganti Password</h3>
                    <button wire:click="closePasswordModal" class="text-slate-400 text-xl">&times;</button>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Password Saat Ini</label>
                        <input type="password" wire:model="currentPassword" autocomplete="current-password"
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm">
                        @error('currentPassword') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Password Baru</label>
                        <input type="password" wire:model="newPassword" autocomplete="new-password"
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm">
                        @error('newPassword') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Konfirmasi Password Baru</label>
                        <input type="password" wire:model="newPassword_confirmation" autocomplete="new-password"
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm">
                        @error('newPassword_confirmation') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
                        <button wire:click="closePasswordModal" class="px-4 py-2 bg-slate-100 text-slate-700 text-sm font-bold rounded-xl">Batal</button>
                        <button wire:click="changePassword" wire:loading.attr="disabled"
                            class="px-4 py-2 bg-mm-blue hover:bg-mm-navy text-white text-sm font-bold rounded-xl disabled:opacity-50">
                            Simpan Password
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</section>
