<div>
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true">
            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" wire:click="close"></div>

            <div class="relative w-full max-w-lg bg-white rounded-3xl shadow-2xl overflow-hidden animate-fade-in-up">

                <div class="bg-gradient-to-r from-mm-navy to-slate-800 px-6 py-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-extrabold text-white">Tulis Ulasan</h3>
                            <p class="text-xs text-slate-300 mt-0.5">Bagikan pengalaman Anda tentang ruangan ini</p>
                        </div>
                        <button wire:click="close"
                            class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-colors">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>
                </div>

                <div class="p-6">

                    @if ($error)
                        <div class="mb-5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-700 flex items-start gap-2">
                            <i class="fa-solid fa-circle-exclamation mt-0.5 shrink-0"></i>
                            <span>{{ $error }}</span>
                        </div>
                    @endif

                    <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl mb-5">
                        <div class="w-10 h-10 rounded-xl bg-mm-blue/10 text-mm-blue flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-hotel text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-mm-navy">{{ $roomName }}</p>
                            <p class="text-[11px] text-slate-400">Booking #{{ $bookingId }} · {{ $initialBookingCode }}</p>
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="block text-xs font-bold text-slate-600 mb-2">Rating *</label>
                        <div class="flex items-center gap-1.5">
                            @for ($i = 1; $i <= 5; $i++)
                                <button type="button"
                                    wire:click="setRating({{ $i }})"
                                    class="star-btn w-9 h-9 rounded-lg text-xl transition-all duration-150 focus:outline-none
                                        {{ $rating >= $i ? 'text-amber-400 scale-110' : 'text-slate-200 hover:text-slate-300' }}"
                                    title="{{ $i }} Bintang">
                                    <i class="fa-solid fa-star"></i>
                                </button>
                            @endfor
                            @if ($rating > 0)
                                <span class="ml-2 text-xs font-bold text-slate-500">{{ $rating }} / 5</span>
                            @endif
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="block text-xs font-bold text-slate-600 mb-2">Ulasan (Opsional)</label>
                        <textarea wire:model.live.debounce.300ms="comment" rows="4"
                            placeholder="Ceritakan pengalaman Anda... (maksimal 500 karakter)"
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-mm-blue focus:ring-2 focus:ring-mm-blue/10 resize-none placeholder:text-slate-300"></textarea>
                        <p class="text-[11px] text-slate-400 mt-1 text-right">{{ strlen($comment) }}/500</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <button wire:click="close"
                            class="flex-1 px-4 py-2.5 border border-slate-200 text-slate-600 font-bold text-sm rounded-xl hover:bg-slate-50 transition-colors">
                            Batal
                        </button>
                        <button wire:click="submit" @disabled($submitting)
                            class="flex-1 px-4 py-2.5 bg-mm-navy hover:bg-mm-blue disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold text-sm rounded-xl transition-colors flex items-center justify-center gap-2">
                            @if ($submitting)
                                <i class="fa-solid fa-spinner fa-spin text-xs"></i>
                                <span>Menyimpan...</span>
                            @else
                                <i class="fa-solid fa-paper-plane text-xs"></i>
                                <span>Kirim Ulasan</span>
                            @endif
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px) scale(0.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.25s ease-out;
        }
    </style>
</div>
