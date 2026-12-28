<div>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6 pt-10">
        <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-card border border-slate-100">
            <div class="grid grid-cols-2 md:grid-cols-5 gap-3 items-center">

                <a href="{{ route('booking.catalog') }}" class="flex items-center space-x-3 text-emerald-600 group">
                    <div
                        class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-sm shrink-0 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-check text-xs"></i>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold tracking-wider block text-emerald-600">Langkah
                            1</span>
                        <span class="text-xs sm:text-sm font-bold text-slate-700 leading-none">Pilih Ruangan</span>
                    </div>
                </a>

                <a href="{{ route('room.detail', $room->id) }}"
                    class="flex items-center space-x-3 text-emerald-600 group">
                    <div
                        class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-sm shrink-0 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-check text-xs"></i>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold tracking-wider block text-emerald-600">Langkah
                            2</span>
                        <span class="text-xs sm:text-sm font-bold text-slate-700 leading-none">Detail & Jadwal</span>
                    </div>
                </a>

                <a href="{{ route('booking.form', $room->id) }}"
                    class="flex items-center space-x-3 text-emerald-600 group">
                    <div
                        class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-sm shrink-0 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-check text-xs"></i>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold tracking-wider block text-emerald-600">Langkah
                            3</span>
                        <span class="text-xs sm:text-sm font-bold text-slate-700 leading-none">Isi Formulir</span>
                    </div>
                </a>

                <div class="flex items-center space-x-3 text-mm-blue">
                    <div
                        class="w-9 h-9 rounded-full bg-mm-blue text-white flex items-center justify-center font-bold text-sm shadow-md shrink-0">
                        4
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold tracking-wider block text-mm-blue">Langkah 4</span>
                        <span class="text-xs sm:text-sm font-bold text-mm-navy leading-none">Konfirmasi</span>
                    </div>
                </div>

                <div class="flex items-center space-x-3 text-slate-400 hidden md:flex">
                    <div
                        class="w-9 h-9 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center font-bold text-sm shrink-0">
                        5
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold tracking-wider block text-slate-400">Langkah
                            5</span>
                        <span class="text-xs sm:text-sm font-bold text-slate-600 leading-none">Pembayaran</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6">
        <div
            class="bg-gradient-to-r from-amber-500 via-amber-600 to-amber-700 rounded-2xl p-4 sm:p-5 text-white shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center space-x-3.5">
                <div
                    class="w-11 h-11 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-stopwatch animate-pulse"></i>
                </div>
                <div>
                    <h4 class="font-extrabold text-sm sm:text-base leading-tight">Slot Sementara Telah Dikunci Khusus
                        Untuk Anda</h4>
                    <p class="text-xs text-amber-100 mt-0.5">Selesaikan konfirmasi dan pembayaran sebelum batas waktu
                        berakhir agar slot tidak terlepas.</p>
                </div>
            </div>

            <div
                class="bg-black/25 backdrop-blur-md px-4 py-2 rounded-xl flex items-center space-x-3 self-start sm:self-auto shrink-0">
                <span class="text-xs text-amber-200 uppercase tracking-wider font-bold">Sisa Waktu:</span>
                <span id="lockTimer" class="font-mono font-extrabold text-xl text-white tracking-widest"
                    wire:ignore>{{ $timeLeft }}</span>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <div class="lg:col-span-8 space-y-6">

                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-card border border-slate-100">
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
                        <div>
                            <span class="text-xs font-bold text-mm-blue uppercase tracking-wider block mb-1">KODE
                                RESERVASI SISTEM</span>
                            <div class="flex items-center space-x-2">
                                <h2 class="text-2xl sm:text-3xl font-extrabold text-mm-navy font-mono"
                                    id="dispBookingCode">
                                    {{ $bookingData['booking_code'] ?? 'MM-' . date('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(5)) }}
                                </h2>
                                <button wire:click="copyBookingCode"
                                    class="text-slate-400 hover:text-mm-blue transition-colors text-xs p-1"
                                    title="Salin Kode">
                                    <i class="fa-regular fa-copy"></i>
                                </button>
                            </div>
                        </div>
                        <div class="flex flex-col sm:items-end">
                            <span class="text-[11px] text-slate-400 block mb-1">Status Pemesanan:</span>
                            <span
                                class="inline-flex items-center space-x-1.5 bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold px-3 py-1 rounded-full">
                                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                <span>Menunggu Pembayaran</span>
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-6">

                        <div class="space-y-3">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Data Penanggung Jawab
                            </h4>

                            <div>
                                <span class="text-[11px] text-slate-400 block">Nama Pemesan</span>
                                <span
                                    class="text-sm font-bold text-slate-800">{{ $bookingData['customer']['name'] ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-slate-400 block">WhatsApp / No. HP</span>
                                <span
                                    class="text-sm font-bold text-slate-800">{{ $bookingData['customer']['phone'] ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-slate-400 block">Email Penerima Invoice</span>
                                <span
                                    class="text-sm font-bold text-slate-800">{{ $bookingData['customer']['email'] ?? '-' }}</span>
                            </div>
                            @if (!empty($bookingData['customer']['company']))
                                <div>
                                    <span class="text-[11px] text-slate-400 block">Perusahaan / Instansi</span>
                                    <span
                                        class="text-sm font-bold text-slate-800">{{ $bookingData['customer']['company'] }}</span>
                                </div>
                            @endif
                            @if (!empty($bookingData['customer']['nik']))
                                <div>
                                    <span class="text-[11px] text-slate-400 block">NIK KTP</span>
                                    <span
                                        class="text-sm font-bold text-slate-800 font-mono">{{ $bookingData['customer']['nik'] }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="space-y-3">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">
                                @if ($isGuestHouse)
                                    Detail Kunjungan &amp; Menginap
                                @elseif($isMeetingRoom)
                                    Spesifikasi Agenda Rapat
                                @else
                                    Detail Acara &amp; Gedung
                                @endif
                            </h4>

                            @if ($isGuestHouse)
                                <div>
                                    <span class="text-[11px] text-slate-400 block">Tujuan Menginap</span>
                                    <span
                                        class="text-sm font-bold text-slate-800">{{ $typeData['stay_purpose'] ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="text-[11px] text-slate-400 block">Jumlah Tamu &amp; Setup Kamar</span>
                                    <span class="text-sm font-bold text-slate-800">{{ $typeData['guest_count'] ?? 1 }}
                                        Orang ({{ $typeData['bed_preference'] ?? 'Standard' }})</span>
                                </div>
                                <div>
                                    <span class="text-[11px] text-slate-400 block">Estimasi Kedatangan</span>
                                    <span
                                        class="text-sm font-bold text-slate-800">{{ $typeData['check_in_estimate'] ?? '14:00 - 17:00 WIB' }}</span>
                                </div>
                                @if (!empty($typeData['special_notes']))
                                    <div>
                                        <span class="text-[11px] text-slate-400 block">Permintaan Khusus</span>
                                        <span
                                            class="text-sm font-medium text-slate-600 italic">{{ $typeData['special_notes'] }}</span>
                                    </div>
                                @endif
                            @elseif($isMeetingRoom)
                                <div>
                                    <span class="text-[11px] text-slate-400 block">Agenda / Nama Rapat</span>
                                    <span
                                        class="text-sm font-bold text-slate-800">{{ $typeData['meeting_title'] ?? ($bookingData['event']['name'] ?? '-') }}</span>
                                </div>
                                <div>
                                    <span class="text-[11px] text-slate-400 block">Jenis Pertemuan &amp; Peserta</span>
                                    <span
                                        class="text-sm font-bold text-slate-800">{{ ucfirst($typeData['meeting_type'] ?? 'Corporate') }}
                                        ({{ $typeData['participant_count'] ?? 1 }} Peserta Hadir)</span>
                                </div>
                                <div>
                                    <span class="text-[11px] text-slate-400 block">Konfigurasi Meja &amp; Kursi</span>
                                    <span
                                        class="text-sm font-bold text-slate-800">{{ $typeData['table_arrangement_label'] ?? ($typeData['table_arrangement'] ?? '-') }}</span>
                                </div>
                                @if (!empty($typeData['it_requirements']))
                                    <div>
                                        <span class="text-[11px] text-slate-400 block">Kebutuhan IT Terpilih</span>
                                        <span
                                            class="text-xs font-semibold text-slate-700">{{ implode(', ', $typeData['it_requirements']) }}</span>
                                    </div>
                                @endif
                                @if (!empty($typeData['special_notes']))
                                    <div>
                                        <span class="text-[11px] text-slate-400 block">Catatan Tambahan</span>
                                        <span
                                            class="text-sm font-medium text-slate-600 italic">{{ $typeData['special_notes'] }}</span>
                                    </div>
                                @endif
                            @else
                                <div>
                                    <span class="text-[11px] text-slate-400 block">Nama / Tema Acara</span>
                                    <span
                                        class="text-sm font-bold text-slate-800">{{ $typeData['event_name'] ?? ($bookingData['event']['name'] ?? '-') }}</span>
                                </div>
                                <div>
                                    <span class="text-[11px] text-slate-400 block">Kategori Acara &amp; Tamu</span>
                                    <span
                                        class="text-sm font-bold text-slate-800">{{ ucfirst($typeData['event_type'] ?? '-') }}
                                        ({{ $typeData['guest_count'] ?? 0 }} Undangan)</span>
                                </div>
                                <div>
                                    <span class="text-[11px] text-slate-400 block">Konfigurasi Ruang &amp; Sesi</span>
                                    <span
                                        class="text-sm font-bold text-slate-800">{{ $typeData['table_arrangement_label'] ?? '-' }}
                                        &#8226; {{ $bookingData['session_label'] ?? '-' }}</span>
                                </div>
                                @if (!empty($typeData['vendor_notes']))
                                    <div>
                                        <span class="text-[11px] text-slate-400 block">Keterangan Vendor Luar</span>
                                        <span
                                            class="text-sm font-medium text-slate-600">{{ $typeData['vendor_notes'] }}</span>
                                    </div>
                                @endif
                                @if (!empty($typeData['special_notes']))
                                    <div>
                                        <span class="text-[11px] text-slate-400 block">Catatan Khusus</span>
                                        <span
                                            class="text-sm font-medium text-slate-600 italic">{{ $typeData['special_notes'] }}</span>
                                    </div>
                                @endif
                            @endif
                        </div>

                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-card border border-slate-100">
                    <div class="flex items-center space-x-4 mb-6">
                        <img src="{{ $room->thumbnailUrl() }}"
                            class="w-20 h-20 rounded-2xl object-cover shrink-0 shadow-sm" alt="{{ $room->name }}">
                        <div>
                            <span
                                class="text-[10px] font-bold text-mm-blue uppercase tracking-wider bg-blue-50 px-2.5 py-0.5 rounded-full inline-block mb-1">{{ $room->category->name }}</span>
                            <h3 class="text-lg font-bold text-mm-navy leading-tight">{{ $room->name }}</h3>
                            <div class="space-y-1">
                                @if ($isGuestHouse)
                                    <p class="text-xs text-slate-500">
                                        <i class="fa-solid fa-calendar-day text-mm-blue mr-1"></i>
                                        <span class="font-bold text-slate-700">Check-in:
                                            {{ \Carbon\Carbon::parse($bookingData['start_date'] ?? now())->format('d M Y') }}
                                            (14:00 WIB)</span>
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        <i class="fa-solid fa-calendar-check text-mm-blue mr-1"></i>
                                        <span class="font-bold text-slate-700">Check-out:
                                            {{ \Carbon\Carbon::parse($bookingData['end_date'] ?? now()->addDay())->format('d M Y') }}
                                            (12:00 WIB)</span>
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        <i class="fa-solid fa-moon text-mm-blue mr-1"></i>
                                        <span
                                            class="font-bold text-emerald-600">{{ $bookingData['number_of_days'] ?? 1 }}
                                            Malam Menginap</span>
                                    </p>
                                @else
                                    <p class="text-xs text-slate-500">
                                        <i class="fa-solid fa-calendar-day text-mm-blue mr-1"></i>
                                        <span class="font-bold text-slate-700">Tanggal:
                                            {{ \Carbon\Carbon::parse($bookingData['start_date'] ?? now())->format('d F Y') }}</span>
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        <i class="fa-solid fa-clock text-mm-blue mr-1"></i>
                                        <span
                                            class="font-bold text-slate-700">{{ $bookingData['session_label'] ?? 'Sesi Standar' }}</span>
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        <i class="fa-solid fa-chair text-mm-blue mr-1"></i>
                                        <span
                                            class="font-bold text-slate-700">{{ $typeData['table_arrangement_label'] ?? ($bookingData['table_arrangement'] ?? 'Tata Letak Standar') }}</span>
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 rounded-2xl p-4 text-xs text-slate-600">
                        <span class="font-bold text-slate-700 block mb-2">Fasilitas Pokok yang Diaktifkan:</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px]">
                            @foreach ($room->facilities->take(4) as $facility)
                                <div class="flex items-center space-x-2">
                                    <i class="fa-solid fa-circle-check text-emerald-500 text-xs"></i>
                                    <span>{{ $facility->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-card border border-slate-100">
                    <h3 class="text-base font-bold text-mm-navy mb-3">Ketentuan Sewa & Kebijakan Reservasi</h3>
                    <div
                        class="text-xs text-slate-500 leading-relaxed space-y-2 mb-4 bg-slate-50 p-4 rounded-2xl max-h-44 overflow-y-auto">
                        <p><strong>1. Pembayaran Penuh:</strong> Transaksi diproses otomatis secara online via payment
                            gateway Midtrans Sandbox (QRIS, VA Bank & Kartu Kredit).</p>
                        <p><strong>2. Konfirmasi Otomatis:</strong> Setelah pembayaran dinyatakan sukses (settlement),
                            status reservasi seketika terkonfirmasi dan slot dikunci di sistem MM Entertainment.</p>
                        <p><strong>3. Batas Penahanan Slot:</strong> Slot tanggal & sesi ini ditahan selama 15 menit.
                            Jika pembayaran tidak diselesaikan sebelum batas waktu berakhir, slot akan otomatis dilepas
                            kembali ke publik.</p>
                        <p><strong>4. Tata Tertib Penggunaan:</strong> Dilarang membawa zat berbahaya, kembang api di
                            dalam ruangan tanpa izin khusus, serta wajib menjaga fasilitas gedung.</p>
                    </div>

                    <label class="flex items-start space-x-3 cursor-pointer">
                        <input type="checkbox" wire:model.live="agreeTerms"
                            class="mt-0.5 w-4 h-4 text-mm-blue rounded border-slate-300 focus:ring-mm-blue">
                        <span class="text-xs text-slate-700 font-medium">
                            Saya telah membaca, memahami, dan menyetujui seluruh ketentuan reservasi dan aturan
                            penggunaan gedung MM Entertainment.
                        </span>
                    </label>
                </div>

            </div>

            <div class="lg:col-span-4 sticky top-28 space-y-6">

                <div class="bg-white rounded-3xl p-6 shadow-xl border border-slate-100">
                    <div class="border-b border-slate-100 pb-4 mb-4">
                        <span class="text-[11px] font-bold text-mm-blue uppercase tracking-wider block mb-0.5">INVOICE
                            PREVIEW</span>
                        <h3 class="text-lg font-extrabold text-mm-navy">Rincian Pembayaran</h3>
                    </div>

                    <div class="space-y-3 text-xs border-b border-slate-100 pb-4 mb-4">
                        @php
                            $basePrice = (int) ($bookingData['base_price'] ?? $room->base_price);
                            $days = (int) ($bookingData['number_of_days'] ?? 1);
                            $sessionExtra = (int) ($bookingData['session_extra'] ?? 0);
                            $addonTotal = (int) ($bookingData['addon_total'] ?? 0);
                            $hourCount = (int) ($bookingData['hour_count'] ?? 1);
                        @endphp
                        @if ($isGuestHouse)
                            <div class="flex items-center justify-between">
                                <span class="text-slate-600">Sewa Pokok {{ $room->name }} ({{ $days }}
                                    Malam)</span>
                                <span class="font-bold text-slate-800">Rp
                                    {{ number_format($basePrice * $days, 0, ',', '.') }}</span>
                            </div>
                        @elseif($isMeetingRoom)
                            <div class="flex items-center justify-between">
                                <span class="text-slate-600">Sewa Pokok {{ $room->name }} ({{ $days }}
                                    Hari, {{ $bookingData['session'] === 'hourly' ? $hourCount : 4 }} Jam)</span>
                                <span class="font-bold text-slate-800">Rp
                                    {{ number_format($basePrice * ($bookingData['session'] === 'hourly' ? $hourCount : 4) * $days, 0, ',', '.') }}</span>
                            </div>
                        @else
                            <div class="flex items-center justify-between">
                                <span class="text-slate-600">Sewa Pokok {{ $room->name }} ({{ $days }}
                                    Hari)</span>
                                <span class="font-bold text-slate-800">Rp
                                    {{ number_format($basePrice * $days, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if ($sessionExtra > 0)
                            <div class="flex items-center justify-between" id="invSessionRow">
                                <span class="text-slate-600">Biaya Sesi Prime</span>
                                <span class="font-bold text-slate-800">+ Rp
                                    {{ number_format($sessionExtra, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if ($addonTotal > 0)
                            <div class="flex items-center justify-between">
                                <span class="text-slate-600">Total Paket Tambahan</span>
                                <span class="font-bold text-slate-800">+ Rp
                                    {{ number_format($addonTotal, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="flex items-center justify-between text-slate-400">
                            <span>Genset Cadangan 150 KVA</span>
                            <span class="text-emerald-600 font-bold">Gratis</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-400">
                            <span>Kebersihan & Keamanan Gedung</span>
                            <span class="text-emerald-600 font-bold">Gratis</span>
                        </div>
                    </div>

                    <div class="space-y-2 text-xs border-b border-slate-100 pb-4 mb-4">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Subtotal Biaya</span>
                            <span class="font-bold text-slate-700">Rp
                                {{ number_format($grandTotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Pajak PB1 / PPN</span>
                            <span class="font-bold text-slate-700">Rp 0 (Termasuk)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Biaya Administrasi Gateway</span>
                            <span class="text-emerald-600 font-bold">Rp 0 (Ditanggung MM)</span>
                        </div>
                    </div>

                    <div class="flex items-baseline justify-between mb-6">
                        <div>
                            <span class="text-xs text-slate-400 block font-medium">Total Pembayaran Penuh</span>
                            <span class="text-2xl font-extrabold text-mm-navy">Rp
                                {{ number_format($grandTotal, 0, ',', '.') }}</span>
                        </div>
                        <span class="text-[10px] font-bold text-slate-400 bg-slate-100 px-2 py-1 rounded-md">IDR</span>
                    </div>

                    <button wire:click="goToPayment" wire:loading.attr="disabled" id="payNowBtn"
                        @disabled(!$agreeTerms)
                        class="w-full bg-mm-navy hover:bg-mm-blue disabled:bg-slate-400 disabled:cursor-not-allowed text-white font-bold text-sm py-4 rounded-2xl transition-all shadow-lg hover:shadow-xl flex items-center justify-center space-x-2 {{ $agreeTerms ? '' : 'opacity-70' }}">
                        <span wire:loading.remove wire:target="goToPayment">
                            <i class="fa-solid fa-credit-card text-xs mr-2"></i>
                            {{ $agreeTerms ? 'Lanjut ke Pembayaran' : 'Setujui Syarat & Ketentuan Terlebih Dahulu' }}
                        </span>
                        <span wire:loading wire:target="goToPayment">
                            <i class="fa-solid fa-spinner fa-spin mr-2"></i>Menyiapkan Transaksi...
                        </span>
                    </button>

                    <a href="{{ route('booking.form', $room->id) }}"
                        class="w-full mt-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs py-3 rounded-2xl transition-colors flex items-center justify-center space-x-1.5">
                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                        <span>Kembali & Ubah Rincian</span>
                    </a>

                    <div class="mt-4 pt-4 border-t border-slate-100 text-[11px] text-slate-400 text-center">
                        <div class="flex items-center justify-center space-x-1.5 mb-1 text-slate-600 font-semibold">
                            <i class="fa-solid fa-shield-halved text-emerald-500"></i>
                            <span>Pembayaran Terproteksi Midtrans Sandbox</span>
                        </div>
                        <p>QRIS, Bank Virtual Account (BCA, Mandiri, BNI, BRI), & Kartu Kredit</p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    @push('scripts')
        <script>
            // Countdown timer: 15 minutes (900 seconds)
            let timeLeft = 900;
            const timerEl = document.getElementById('lockTimer');

            const countdownInterval = setInterval(() => {
                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;
                timerEl.innerText = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

                if (timeLeft <= 0) {
                    clearInterval(countdownInterval);
                    alert(
                        'Batas waktu penahanan slot (15 menit) telah kedaluwarsa. Silakan periksa kembali ketersediaan tanggal.'
                        );
                    window.location.href = '{{ route('booking.catalog') }}';
                }
                timeLeft--;
            }, 1000);

            function copyBookingCode() {
                const code = document.getElementById('dispBookingCode').innerText;
                navigator.clipboard.writeText(code).then(() => {
                    alert(`Kode Booking ${code} disalin ke clipboard!`);
                });
            }
        </script>
    @endpush
</div>
