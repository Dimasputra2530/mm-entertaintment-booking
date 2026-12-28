<div>
    @if ($showSuccessSection)
        <section class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="bg-white rounded-3xl p-8 sm:p-10 shadow-xl shadow-slate-100 border border-slate-100/80 text-center relative overflow-hidden">

                <div class="absolute -top-24 -right-24 w-48 h-48 bg-emerald-50 rounded-full blur-3xl pointer-events-none"></div>

                <div class="w-20 h-20 rounded-3xl bg-emerald-50 text-emerald-500 flex items-center justify-center text-3xl mx-auto mb-5 shadow-inner border border-emerald-100">
                    <i class="fa-solid fa-check"></i>
                </div>

                <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-extrabold uppercase tracking-wider border border-emerald-200/60 mb-2">
                    Pembayaran Berhasil
                </span>

                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-1">Reservasi Anda Terkonfirmasi</h1>

                <p class="text-sm text-slate-500 mt-2">
                    Kode booking <strong class="font-mono font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded-md">{{ $booking->booking_code }}</strong>
                </p>

                <div class="mt-6 grid sm:grid-cols-2 gap-3 text-left bg-slate-50/80 rounded-2xl p-4 border border-slate-100">
                    <div class="p-2">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block mb-0.5">Ruangan</span>
                        <span class="text-sm font-bold text-slate-800">{{ $booking->room->name }}</span>
                    </div>
                    <div class="p-2">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block mb-0.5">Total Pembayaran</span>
                        <span class="text-sm font-bold text-emerald-600">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('invoice.view', $booking) }}" target="_blank" rel="noopener"
                        class="inline-flex items-center gap-2 px-6 py-3.5 bg-blue-50 hover:bg-blue-100 text-mm-navy text-sm font-bold rounded-2xl transition-all border border-blue-100">
                        <i class="fa-solid fa-eye text-xs"></i>
                        <span>Lihat Invoice</span>
                    </a>
                    <a href="{{ route('invoice.download', $booking) }}"
                        class="inline-flex items-center gap-2 px-6 py-3.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-2xl transition-all shadow-lg shadow-blue-600/20">
                        <i class="fa-solid fa-download text-xs"></i>
                        <span>Download Invoice</span>
                    </a>
                    @if (!$booking->hasReview())
                        <a href="{{ route('customer.profile') }}?open-review={{ $booking->id }}"
                            class="inline-flex items-center gap-2 px-6 py-3.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-bold rounded-2xl transition-all shadow-lg shadow-emerald-500/20 hover:-translate-y-0.5">
                            <i class="fa-solid fa-star text-xs"></i>
                            <span>Isi Ulasan</span>
                        </a>
                    @else
                        <span class="inline-flex items-center gap-2 px-6 py-3.5 bg-amber-50 text-amber-700 text-sm font-bold rounded-2xl border border-amber-200/60 shadow-sm">
                            <i class="fa-solid fa-circle-check text-xs"></i>
                            <span>Ulasan Sudah Dikirim</span>
                        </span>
                    @endif
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center gap-2 px-6 py-3.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold rounded-2xl transition-all shadow-lg shadow-slate-900/10 hover:-translate-y-0.5">
                        <i class="fa-solid fa-house"></i>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </div>
        </section>
    @elseif ($isExpired)
        <section class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="bg-white rounded-3xl p-8 sm:p-10 shadow-xl shadow-slate-100 border border-slate-100/80 text-center relative overflow-hidden">
                <div class="absolute -top-24 -right-24 w-48 h-48 bg-rose-50 rounded-full blur-3xl pointer-events-none"></div>

                <div class="w-20 h-20 rounded-3xl bg-rose-50 text-rose-500 flex items-center justify-center text-3xl mx-auto mb-5 shadow-inner border border-rose-100">
                    <i class="fa-solid fa-hourglass-end"></i>
                </div>

                <span class="inline-block px-3.5 py-1 rounded-full bg-rose-50 text-rose-600 text-xs font-extrabold uppercase tracking-wider border border-rose-200/60 mb-2">
                    Waktu Pembayaran Habis
                </span>

                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-1">Batas Waktu Telah Berakhir</h1>

                <p class="text-sm text-slate-500 mt-3 leading-relaxed max-w-md mx-auto">
                    Batas waktu penahanan slot sementara untuk kode booking
                    <strong class="font-mono font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded-md">{{ $booking->booking_code }}</strong>
                    telah habis. Slot jadwal telah dibuka kembali dan Anda perlu mengulang proses pemesanan dari awal.
                </p>

                <div class="mt-6 grid sm:grid-cols-2 gap-3 text-left bg-slate-50/80 rounded-2xl p-4 border border-slate-100">
                    <div class="p-2">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block mb-0.5">Ruangan</span>
                        <span class="text-sm font-bold text-slate-800">{{ $booking->room->name }}</span>
                    </div>
                    <div class="p-2">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block mb-0.5">Status</span>
                        <span class="text-sm font-bold text-rose-600">Kedaluwarsa</span>
                    </div>
                </div>

                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('room.detail', $booking->room_id) }}"
                        class="inline-flex items-center gap-2 px-6 py-3.5 bg-mm-navy hover:bg-mm-blue text-white text-sm font-bold rounded-2xl transition-all shadow-lg shadow-slate-900/10 hover:-translate-y-0.5">
                        <i class="fa-solid fa-rotate-right text-xs"></i>
                        <span>Pesan Ulang dari Awal</span>
                    </a>
                    <a href="{{ route('booking.catalog') }}"
                        class="inline-flex items-center gap-2 px-6 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-2xl transition-all">
                        <i class="fa-solid fa-grid-2 text-xs"></i>
                        <span>Lihat Katalog Ruangan</span>
                    </a>
                </div>
            </div>
        </section>
    @else
        <section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6"
            @if ($paymentStatus === \App\Enums\PaymentStatus::UNPAID->value && $chargeDetails) wire:poll.10s="pollPaymentStatus" @endif>

            <div class="bg-gradient-to-r from-amber-500 via-amber-600 to-amber-700 rounded-2xl p-4 sm:p-5 text-white shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div class="flex items-center space-x-3.5">
                    <div class="w-11 h-11 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-stopwatch animate-pulse"></i>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-sm sm:text-base leading-tight">Slot Sementara Sedang Dikunci Untuk Anda</h4>
                        <p class="text-xs text-amber-100 mt-0.5">Selesaikan pembayaran sebelum batas waktu berakhir agar slot tidak otomatis dibuka kembali.</p>
                    </div>
                </div>

                <div class="bg-black/25 backdrop-blur-md px-4 py-2 rounded-xl flex items-center space-x-3 self-start sm:self-auto shrink-0">
                    <span class="text-xs text-amber-200 uppercase tracking-wider font-bold">Sisa Waktu:</span>
                    <span id="paymentLockTimer" class="font-mono font-extrabold text-xl text-white tracking-widest" wire:ignore>
                        {{ sprintf('%02d:%02d', intdiv((int) $remainingSeconds, 60), ((int) $remainingSeconds) % 60) }}
                    </span>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-xl shadow-slate-100 border border-slate-100/80 mb-6 relative overflow-hidden">
                <div class="flex items-center justify-between gap-4 flex-wrap">
                    <div>
                        <span class="text-xs font-extrabold text-blue-600 uppercase tracking-widest">Total Tagihan</span>
                        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1">Rp {{ number_format($grandTotal, 0, ',', '.') }}</h1>
                    </div>
                    <span class="text-xs font-bold px-4 py-2 rounded-xl bg-amber-50 text-amber-700 border border-amber-200/60 shadow-sm flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                        {{ $paymentStatus }}
                    </span>
                </div>

                <div class="flex flex-wrap gap-x-6 gap-y-2 text-xs text-slate-500 mt-4 pt-4 border-t border-slate-100">
                    <span>Booking: <strong class="font-mono text-slate-700">{{ $booking->booking_code }}</strong></span>
                    <span>Order ID: <strong class="font-mono text-slate-700">{{ $payment->order_id }}</strong></span>
                    <span>Ruangan: <strong class="text-slate-700">{{ $booking->room->name }}</strong></span>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-xl shadow-slate-100 border border-slate-100/80">
                @if ($paymentError)
                    <div role="alert" class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-sm text-rose-700 flex items-start gap-3 shadow-sm">
                        <i class="fa-solid fa-triangle-exclamation text-rose-500 mt-0.5"></i>
                        <span>{{ $paymentError }}</span>
                    </div>
                @endif

                @if (!$chargeDetails)
                    @php
                        $methodIcons = [
                            'credit_card' => 'kartukredit.png',
                            'qris' => 'qris.png',
                            'gopay' => 'gopay.png',
                            'shopeepay' => 'shopee.png',
                            'bca_va' => 'bca.png',
                            'bni_va' => 'bni.png',
                            'bri_va' => 'bri.png',
                            'cimb_va' => 'cimb.png',
                            'permata_va' => 'permata.png',
                            'mandiri_bill' => 'mandiri.png',
                            'alfamart' => 'alfamart.png',
                            'indomaret' => 'indomaret.png',
                            'akulaku' => 'akulaku.png',
                            'kredivo' => 'kredivo.png',
                        ];
                        $methodGroups = collect($paymentMethods)->groupBy('group', true);
                    @endphp

                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900">Pilih Metode Pembayaran</h2>
                        <p class="text-sm text-slate-500 mt-1">Pilih salah satu metode di bawah untuk memproses pembayaran instan Midtrans.</p>
                    </div>

                    <div class="space-y-6 mt-6">
                        @foreach ($methodGroups as $group => $methods)
                            <fieldset>
                                <legend class="text-xs font-black uppercase tracking-wider text-slate-400 mb-3">
                                    {{ $group }}
                                </legend>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                    @foreach ($methods as $methodKey => $method)
                                        @php
                                            $methodIcon = $methodIcons[$methodKey] ?? '';
                                        @endphp
                                        <button type="button" wire:click="selectPaymentMethod('{{ $methodKey }}')"
                                            aria-pressed="{{ $paymentMethod === $methodKey ? 'true' : 'false' }}"
                                            @class([
                                                'relative p-4 rounded-2xl border-2 text-left transition-all flex flex-col justify-between group',
                                                'border-emerald-500 bg-emerald-50/40 ring-4 ring-emerald-500/10 shadow-md shadow-emerald-500/5' => $paymentMethod === $methodKey,
                                                'border-slate-100 hover:border-slate-200 bg-slate-50/50 hover:bg-white shadow-sm' => $paymentMethod !== $methodKey,
                                            ])>

                                            <div class="h-10 flex items-center mb-3">
                                                @if ($methodIcon)
                                                    <img src="{{ asset('assets/payment-methods/' . $methodIcon) }}"
                                                         alt="{{ $method['label'] }}"
                                                         class="max-h-8 max-w-[90px] object-contain transition-transform group-hover:scale-105"
                                                         loading="lazy">
                                                @else
                                                    <span class="text-xs font-bold text-slate-400">Logo</span>
                                                @endif
                                            </div>

                                            <div>
                                                <span class="text-xs font-extrabold text-slate-800 block line-clamp-1">{{ $method['label'] }}</span>
                                            </div>

                                            @if ($paymentMethod === $methodKey)
                                                <span class="absolute right-3 top-3 w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px] shadow-sm">
                                                    <i class="fa-solid fa-check" aria-hidden="true"></i>
                                                </span>
                                            @endif
                                        </button>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endforeach
                    </div>

                    @if ($paymentMethod === 'credit_card')
                        <div class="mt-6 p-5 bg-slate-50 rounded-2xl border border-slate-100 grid sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label for="cardNumber" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Kartu</label>
                                <input id="cardNumber" inputmode="numeric" autocomplete="cc-number"
                                    class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"
                                    placeholder="4111 2222 3333 4444">
                            </div>
                            <div>
                                <label for="cardExpiryMonth" class="block text-xs font-bold text-slate-700 mb-1.5">Bulan Kedaluwarsa</label>
                                <input id="cardExpiryMonth" inputmode="numeric" autocomplete="cc-exp-month"
                                    maxlength="2" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"
                                    placeholder="MM">
                            </div>
                            <div>
                                <label for="cardExpiryYear" class="block text-xs font-bold text-slate-700 mb-1.5">Tahun Kedaluwarsa</label>
                                <input id="cardExpiryYear" inputmode="numeric" autocomplete="cc-exp-year" maxlength="4"
                                    class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"
                                    placeholder="YYYY">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="cardCvv" class="block text-xs font-bold text-slate-700 mb-1.5">CVV / Kode Keamanan</label>
                                <input id="cardCvv" type="password" inputmode="numeric" autocomplete="cc-csc"
                                    maxlength="4" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"
                                    placeholder="123">
                            </div>
                            <p class="sm:col-span-2 text-[11px] text-slate-400 flex items-center gap-1.5">
                                <i class="fa-solid fa-lock text-slate-400"></i>
                                Data kartu dikirim aman langsung ke Midtrans untuk tokenisasi terenkripsi.
                            </p>
                        </div>
                    @endif

                    <p id="cardTokenError" role="alert"
                        class="hidden mt-4 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-sm text-rose-700"></p>

                    <div class="mt-6">
                        @if ($paymentMethod === 'credit_card')
                            <button type="button" onclick="tokenizeMidtransCard(this)" wire:loading.attr="disabled"
                                wire:target="startPayment"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-4 bg-slate-900 hover:bg-slate-800 disabled:bg-slate-300 text-white text-sm font-bold rounded-2xl transition-all shadow-lg shadow-slate-900/10">
                                <i class="fa-solid fa-lock text-xs"></i>
                                <span wire:loading.remove wire:target="startPayment">Bayar dengan Kartu</span>
                                <span wire:loading wire:target="startPayment">Menyiapkan transaksi...</span>
                            </button>
                        @else
                            <button type="button" wire:click="startPayment" wire:loading.attr="disabled"
                                wire:target="startPayment" @disabled(blank($paymentMethod))
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-4 bg-slate-900 hover:bg-slate-800 disabled:bg-slate-200 disabled:text-slate-400 disabled:cursor-not-allowed text-white text-sm font-bold rounded-2xl transition-all shadow-lg shadow-slate-900/10">
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                                <span wire:loading.remove wire:target="startPayment">
                                    {{ $paymentMethod ? 'Buat Instruksi Pembayaran' : 'Pilih Metode Pembayaran Dulu' }}
                                </span>
                                <span wire:loading wire:target="startPayment">Menyiapkan transaksi...</span>
                            </button>
                        @endif
                    </div>
                @else
                    @php
                        $selectedMethod = $paymentMethods[$chargeDetails['selected_method'] ?? $paymentMethod] ?? null;
                        $qrAction =
                            collect($chargeDetails['actions'] ?? [])->firstWhere('name', 'generate-qr-code') ??
                            collect($chargeDetails['actions'] ?? [])->firstWhere('name', 'generate-qr-code-v2');
                        $deeplinkAction = collect($chargeDetails['actions'] ?? [])->firstWhere(
                            'name',
                            'deeplink-redirect',
                        );
                        $qrUrl = $qrAction['url'] ?? null;
                        $vaNumber =
                            data_get($chargeDetails, 'va_numbers.0.va_number') ??
                            ($chargeDetails['permata_va_number'] ?? null);
                        $bankName = strtoupper(
                            data_get($chargeDetails, 'va_numbers.0.bank', $chargeDetails['bank'] ?? ''),
                        );
                        $redirectUrl = $chargeDetails['redirect_url'] ?? ($deeplinkAction['url'] ?? null);
                    @endphp

                    <div class="text-center py-2">
                        <h2 class="text-xl font-black text-slate-900">
                            {{ $selectedMethod['label'] ?? 'Instruksi Pembayaran' }}
                        </h2>

                        @if ($qrUrl)
                            <div class="p-4 bg-white border border-slate-200 rounded-3xl inline-block shadow-sm mt-6">
                                <img src="{{ $qrUrl }}" alt="QR pembayaran {{ $booking->booking_code }}"
                                    class="w-52 h-52 object-contain mx-auto">
                            </div>
                            <p class="text-xs text-slate-500 mt-3">Scan QRIS di atas menggunakan aplikasi e-wallet atau mobile banking Anda.</p>
                            <p class="text-xs text-slate-500 mt-3">Pembayaran Anda akan otomatis terverifikasi oleh sistem setelah transaksi sukses</p>
                            @if (!$isProduction)
    
                            @endif
                        @elseif ($vaNumber)
                            <div class="mt-6 max-w-sm mx-auto bg-slate-50 rounded-2xl p-5 border border-slate-100">
                                <span class="text-xs text-slate-400 block mb-1">Nomor Virtual Account ({{ $bankName }})</span>
                                <div class="flex items-center justify-center gap-3">
                                    <code id="vaNumber"
                                        class="text-xl font-black font-mono tracking-wider text-slate-800">{{ $vaNumber }}</code>
                                    <button type="button"
                                        onclick="navigator.clipboard.writeText(document.getElementById('vaNumber').textContent.trim())"
                                        title="Salin nomor VA"
                                        class="w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 flex items-center justify-center transition-colors shadow-sm">
                                        <i class="fa-regular fa-copy text-sm"></i>
                                    </button>
                                </div>
                            </div>
                            <p class="text-xs text-slate-500 mt-3">Lakukan transfer sesuai total tagihan ke nomor Virtual Account di atas.</p>
                        @elseif (isset($chargeDetails['bill_key'], $chargeDetails['biller_code']))
                            <div class="mt-6 max-w-sm mx-auto bg-slate-50 rounded-2xl p-5 border border-slate-100 space-y-3 text-left">
                                <div>
                                    <span class="text-xs text-slate-400 block">Biller Code</span>
                                    <code class="font-mono font-bold text-slate-800 text-base">{{ $chargeDetails['biller_code'] }}</code>
                                </div>
                                <div>
                                    <span class="text-xs text-slate-400 block">Bill Key</span>
                                    <code class="font-mono font-bold text-slate-800 text-base">{{ $chargeDetails['bill_key'] }}</code>
                                </div>
                            </div>
                        @elseif (isset($chargeDetails['payment_code']))
                            <div class="mt-6 max-w-sm mx-auto bg-slate-50 rounded-2xl p-5 border border-slate-100">
                                <span class="text-xs text-slate-400 block mb-1">Kode Pembayaran ({{ $chargeDetails['store'] ?? ($selectedMethod['store'] ?? 'Retail') }})</span>
                                <div class="flex items-center justify-center gap-3">
                                    <code id="paymentCode"
                                        class="text-xl font-black font-mono tracking-wider text-slate-800">{{ $chargeDetails['payment_code'] }}</code>
                                    <button type="button"
                                        onclick="navigator.clipboard.writeText(document.getElementById('paymentCode').textContent.trim())"
                                        title="Salin kode pembayaran"
                                        class="w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 flex items-center justify-center transition-colors shadow-sm">
                                        <i class="fa-regular fa-copy text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        @elseif (($chargeDetails['payment_type'] ?? null) === 'credit_card' && $redirectUrl)
                            <p class="text-sm text-slate-500 mt-2">Lanjutkan verifikasi 3D Secure untuk mengamankan pembayaran kartu Anda.</p>
                            <a href="{{ $redirectUrl }}"
                                class="mt-6 inline-flex items-center gap-2 px-6 py-3.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold rounded-2xl transition-all shadow-lg shadow-slate-900/10">
                                <i class="fa-solid fa-shield-halved"></i>
                                <span>Lanjutkan Verifikasi 3DS</span>
                            </a>
                        @elseif ($redirectUrl)
                            <p class="text-sm text-slate-500 mt-2">Selesaikan pembayaran langsung melalui aplikasi atau halaman resmi.</p>
                            <a href="{{ $redirectUrl }}" target="_blank" rel="noopener noreferrer"
                                class="mt-6 inline-flex items-center gap-2 px-6 py-3.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold rounded-2xl transition-all shadow-lg shadow-slate-900/10">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                <span>Lanjutkan Pembayaran</span>
                            </a>
                        @else
                            <p class="text-sm text-slate-500 mt-2">Status transaksi saat ini: <strong class="text-slate-700 capitalize">{{ $chargeDetails['transaction_status'] ?? 'pending' }}</strong></p>
                        @endif

                        </div>

                    <div class="mt-8 pt-5 border-t border-slate-100 flex justify-between items-center">
                        <button type="button" wire:click="openResetModal"
                            class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-rose-600 transition-colors bg-slate-50 hover:bg-rose-50 px-4 py-2.5 rounded-xl border border-slate-200/60">
                            <i class="fa-solid fa-rotate-left"></i>
                            <span>Ganti Metode Pembayaran</span>
                        </button>
                    </div>
                @endif

                <div class="mt-8 pt-5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span>Butuh waktu beberapa saat setelah transfer?</span>
                    <button type="button" wire:click="refreshPaymentStatus" wire:loading.attr="disabled"
                        wire:target="refreshPaymentStatus"
                        class="inline-flex items-center gap-2 font-bold px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-xl transition-all">
                        <i wire:loading.remove wire:target="refreshPaymentStatus" class="fa-solid fa-rotate"></i>
                        <i wire:loading wire:target="refreshPaymentStatus" class="fa-solid fa-spinner fa-spin"></i>
                        <span wire:loading.remove wire:target="refreshPaymentStatus">Periksa Status Pembayaran</span>
                        <span wire:loading wire:target="refreshPaymentStatus">Memeriksa...</span>
                    </button>
                </div>
            </div>

            @push('scripts')
                <script id="midtrans-script" src="https://api.midtrans.com/v2/assets/js/midtrans-new-3ds.min.js"
                    data-environment="{{ $isProduction ? 'production' : 'sandbox' }}" data-client-key="{{ $clientKey }}"></script>
                <script>
                    window.tokenizeMidtransCard = function(button) {
                        const error = document.getElementById('cardTokenError');
                        const fail = (message) => {
                            error.textContent = message || 'Kartu tidak dapat diverifikasi. Periksa kembali data kartu Anda.';
                            error.classList.remove('hidden');
                            button.disabled = false;
                        };

                        if (!window.MidtransNew3ds) {
                            fail('Layanan Midtrans belum siap. Silakan muat ulang halaman.');
                            return;
                        }

                        error.classList.add('hidden');
                        button.disabled = true;
                        window.MidtransNew3ds.getCardToken({
                            card_number: document.getElementById('cardNumber').value.replace(/\s+/g, ''),
                            card_exp_month: document.getElementById('cardExpiryMonth').value,
                            card_exp_year: document.getElementById('cardExpiryYear').value,
                            card_cvv: document.getElementById('cardCvv').value,
                        }, {
                            onSuccess: (response) => {
                                const componentRoot = button.closest('[wire\\:id]');
                                window.Livewire.find(componentRoot.getAttribute('wire:id'))
                                    .call('startPayment', response.token_id)
                                    .finally(() => {
                                        button.disabled = false;
                                    });
                            },
                            onFailure: (response) => fail(response.status_message),
                        });
                    };

                    (function initPaymentCountdown() {
                        const timerEl = document.getElementById('paymentLockTimer');
                        if (!timerEl) return;

                        const initialSeconds = {{ (int) $remainingSeconds }};
                        const targetEndTime = Date.now() + (initialSeconds * 1000);
                        let expiredTriggered = false;

                        const formatTime = (totalSeconds) => {
                            const minutes = Math.floor(totalSeconds / 60);
                            const seconds = totalSeconds % 60;
                            return `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                        };

                        const triggerExpire = () => {
                            if (expiredTriggered) return;
                            expiredTriggered = true;

                            const componentRoot = timerEl.closest('[wire\\:id]');
                            if (componentRoot && window.Livewire) {
                                window.Livewire.find(componentRoot.getAttribute('wire:id'))?.call('expireBooking');
                            }
                        };

                        const tick = () => {
                            if (!document.body.contains(timerEl)) {
                                clearInterval(intervalId);
                                return;
                            }

                            const secondsLeft = Math.max(0, Math.ceil((targetEndTime - Date.now()) / 1000));
                            timerEl.textContent = formatTime(secondsLeft);

                            if (secondsLeft <= 0) {
                                clearInterval(intervalId);
                                triggerExpire();
                            }
                        };

                        tick();
                        const intervalId = setInterval(tick, 500);
                    })();
                </script>
            @endpush
        </section>
    @endif

    @if ($showResetModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn"
            wire:click="closeResetModal">
            <div class="bg-white rounded-3xl shadow-2xl max-w-sm w-full p-6 text-center border border-slate-100 transform transition-all"
                wire:click.stop>
                <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center mx-auto mb-4 border border-amber-200/60 text-2xl shadow-inner">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>

                <h3 class="text-lg font-black text-slate-900">Ganti Metode Pembayaran?</h3>
                <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                    Instruksi pembayaran saat ini akan dibatalkan, dan Anda dapat memilih ulang metode pembayaran baru.
                </p>

                <div class="mt-6 flex items-center gap-3">
                    <button type="button" wire:click="closeResetModal"
                        class="flex-1 px-4 py-3 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-xs transition-colors">
                        Batal
                    </button>
                    <button type="button" wire:click="resetPayment" wire:loading.attr="disabled" wire:target="resetPayment"
                        class="flex-1 px-4 py-3 rounded-xl bg-rose-500 hover:bg-rose-600 disabled:opacity-50 text-white font-bold text-xs transition-colors shadow-lg shadow-rose-500/20 flex items-center justify-center gap-2">
                        <i wire:loading.remove wire:target="resetPayment" class="fa-solid fa-rotate-left"></i>
                        <i wire:loading wire:target="resetPayment" class="fa-solid fa-spinner fa-spin"></i>
                        <span wire:loading.remove wire:target="resetPayment">Ya, Ganti</span>
                        <span wire:loading wire:target="resetPayment">Mereset...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
