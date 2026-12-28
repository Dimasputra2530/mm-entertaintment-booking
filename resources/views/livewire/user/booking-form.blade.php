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
                        <span class="text-xs sm:text-sm font-bold text-slate-700 leading-none">Detail &amp;
                            Jadwal</span>
                    </div>
                </a>

                <div class="flex items-center space-x-3 text-mm-blue">
                    <div
                        class="w-9 h-9 rounded-full bg-mm-blue text-white flex items-center justify-center font-bold text-sm shadow-md shrink-0">
                        3
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold tracking-wider block text-mm-blue">Langkah 3</span>
                        <span class="text-xs sm:text-sm font-bold text-mm-navy leading-none">Isi Formulir</span>
                    </div>
                </div>

                <div class="flex items-center space-x-3 text-slate-400 hidden md:flex">
                    <div
                        class="w-9 h-9 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center font-bold text-sm shrink-0">
                        4
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold tracking-wider block text-slate-400">Langkah
                            4</span>
                        <span class="text-xs sm:text-sm font-bold text-slate-600 leading-none">Konfirmasi</span>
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

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start min-w-0">

            <div class="col-span-full w-full min-w-0 lg:col-span-8 space-y-6">

                <form wire:submit.prevent="submitForm" class="space-y-6">

                    @if ($errors->any())
                        <div
                            class="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-700 text-xs flex items-center space-x-3">
                            <i class="fa-solid fa-triangle-exclamation text-rose-500 text-base shrink-0"></i>
                            <div>
                                <strong class="font-bold block">Mohon periksa kembali formulir Anda:</strong>
                                <span>Terdapat kolom wajib yang belum diisi dengan benar. Silakan cek pesan di bawah
                                    setiap input.</span>
                            </div>
                        </div>
                    @endif

                    <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-card border border-slate-100">
                        <div class="flex items-center space-x-3 pb-4 mb-6 border-b border-slate-100">
                            <div
                                class="w-10 h-10 rounded-2xl bg-blue-50 text-mm-blue flex items-center justify-center font-bold">
                                <i class="fa-solid fa-user text-sm"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-mm-navy">Informasi Kontak Pemesan</h2>
                                <p class="text-xs text-slate-500">Tanda terima booking dan invoice resmi akan dikirimkan
                                    ke kontak ini.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            <div class="sm:col-span-2">
                                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                                    Nama Lengkap Sesuai KTP <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" wire:model="custName" placeholder="Contoh: Budi Pratama Santoso"
                                    class="w-full px-4 py-3 bg-slate-50 border @error('custName') border-rose-500 bg-rose-50/30 @else border-slate-200 @enderror rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue focus:bg-white transition-all">
                                @error('custName')
                                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                                    Nomor WhatsApp / HP Aktif <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="tel" wire:model="custPhone" placeholder="081234567890"
                                        class="w-full pl-10 pr-4 py-3 bg-slate-50 border @error('custPhone') border-rose-500 bg-rose-50/30 @else border-slate-200 @enderror rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue focus:bg-white transition-all">
                                    <i
                                        class="fa-brands fa-whatsapp absolute left-3.5 top-1/2 -translate-y-1/2 text-emerald-500 text-sm"></i>
                                </div>
                                @error('custPhone')
                                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                                @else
                                    <span class="text-[10px] text-slate-400 mt-1 block">Notifikasi status booking akan
                                        dikirimkan ke nomor ini.</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                                    Alamat Email <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="email" wire:model="custEmail" placeholder="nama@email.com"
                                        class="w-full pl-10 pr-4 py-3 bg-slate-50 border @error('custEmail') border-rose-500 bg-rose-50/30 @else border-slate-200 @enderror rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue focus:bg-white transition-all">
                                    <i
                                        class="fa-regular fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                </div>
                                @error('custEmail')
                                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                                @else
                                    <span class="text-[10px] text-slate-400 mt-1 block">Voucher booking &amp; invoice
                                        dikirim ke email ini.</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                                    Nama Perusahaan / Instansi @if ($isMeetingRoom)
                                    <span class="text-rose-500">*</span>@else<span
                                            class="text-slate-400 font-normal">(Opsional)</span>
                                    @endif
                                </label>
                                <input type="text" wire:model="custCompany"
                                    placeholder="Contoh: PT Kreasi Bangsa / Komunitas Seni"
                                    class="w-full px-4 py-3 bg-slate-50 border @error('custCompany') border-rose-500 bg-rose-50/30 @else border-slate-200 @enderror rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue focus:bg-white transition-all">
                                @error('custCompany')
                                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                                    Nomor NIK KTP @if ($isGuestHouse || $isEventHall)
                                    <span class="text-rose-500">*</span>@else<span
                                            class="text-slate-400 font-normal">(Opsional)</span>
                                    @endif
                                </label>
                                <input type="text" wire:model="custNik" placeholder="321201xxxxxxxxxx (16 digit)"
                                    class="w-full px-4 py-3 bg-slate-50 border @error('custNik') border-rose-500 bg-rose-50/30 @else border-slate-200 @enderror rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue focus:bg-white transition-all">
                                @error('custNik')
                                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                                @else
                                    <span class="text-[10px] text-slate-400 mt-1 block">Wajib untuk izin penggunaan dan
                                        registrasi tamu resmi.</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    @if ($isGuestHouse)

                        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-card border border-slate-100">
                            <div class="flex items-center space-x-3 pb-4 mb-6 border-b border-slate-100">
                                <div
                                    class="w-10 h-10 rounded-2xl bg-pink-50 text-pink-600 flex items-center justify-center font-bold">
                                    <i class="fa-solid fa-bed text-sm"></i>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-mm-navy">Detail Kunjungan &amp; Tamu Menginap</h2>
                                    <p class="text-xs text-slate-500">Informasikan tujuan menginap dan kebutuhan kamar
                                        demi kenyamanan Anda.</p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                    <div>
                                        <label
                                            class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                                            Tujuan Menginap <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <select wire:model="stayPurpose" required
                                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue appearance-none cursor-pointer">
                                                <option value="">Pilih tujuan menginap</option>
                                                <option value="Liburan / Istirahat">Liburan / Istirahat Santai</option>
                                                <option value="Keperluan Bisnis / Pekerjaan">Keperluan Bisnis /
                                                    Perjalanan Dinas</option>
                                                <option value="Transit & Istirahat">Transit &amp; Singgah Sementara
                                                </option>
                                                <option value="Acara Keluarga / Pernikahan">Menghadiri Acara Pernikahan
                                                    / Keluarga</option>
                                                <option value="Lainnya">Lainnya</option>
                                            </select>
                                            <i
                                                class="fa-solid fa-chevron-down absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                                        </div>
                                        @error('stayPurpose')
                                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                                            Jumlah Tamu Menginap <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <input type="number" wire:model.live="guestCount" min="1"
                                                max="{{ $room->capacity_max }}"
                                                class="w-full px-4 py-3 bg-slate-50 border @error('guestCount') border-rose-500 bg-rose-50/30 @else border-slate-200 @enderror rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue focus:bg-white transition-all">
                                            <span
                                                class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400">Orang</span>
                                        </div>
                                        @error('guestCount')
                                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                                        @else
                                            <span class="text-[10px] text-slate-400 mt-1 block">Kapasitas maksimal unit:
                                                {{ $room->capacity_max }} orang.</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label
                                            class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">
                                            Preferensi Ranjang &amp; Kamar <span class="text-rose-500">*</span>
                                        </label>
                                        <select wire:model="bedPreference" required
                                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue">
                                            <option value="">Pilih preferensi ranjang</option>
                                            <option value="Standard Setup">Standard Setup (Bersih Siap Pakai)</option>
                                            <option value="King / Queen Bed">1 Ranjang Besar (King / Queen Bed)
                                            </option>
                                            <option value="Twin Bed">2 Ranjang Terpisah (Twin Bed)</option>
                                            <option value="Kamar Bebas Rokok">Kamar Non-Smoking (Bebas Asap Rokok)
                                            </option>
                                        </select>
                                        @error('bedPreference')
                                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">
                                            Perkiraan Jam Check-in (Kedatangan) <span class="text-rose-500">*</span>
                                        </label>
                                        <select wire:model="checkInEstimate" required
                                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue">
                                            <option value="">Pilih perkiraan jam check-in</option>
                                            <option value="14:00 - 17:00">14:00 - 17:00 WIB (Sore)</option>
                                            <option value="17:00 - 20:00">17:00 - 20:00 WIB (Malam)</option>
                                            <option value="Di atas 20:00">Di atas 20:00 WIB (Late Check-in)</option>
                                        </select>
                                        @error('checkInEstimate')
                                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif($isMeetingRoom)

                        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-card border border-slate-100">
                            <div class="flex items-center space-x-3 pb-4 mb-6 border-b border-slate-100">
                                <div
                                    class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                                    <i class="fa-solid fa-users-rectangle text-sm"></i>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-mm-navy">Detail Rapat &amp; Konfigurasi Meja</h2>
                                    <p class="text-xs text-slate-500">Bantu tim kami mempersiapkan tata meja dan
                                        perlengkapan presentasi Anda.</p>
                                </div>
                            </div>

                            <div class="space-y-4">

                                <div>
                                    <label
                                        class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                                        Agenda / Nama Pertemuan <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" wire:model="eventName"
                                        placeholder="Contoh: Rapat Koordinasi Tahunan, Presentasi Tender, Workshop Tim"
                                        class="w-full px-4 py-3 bg-slate-50 border @error('eventName') border-rose-500 bg-rose-50/30 @else border-slate-200 @enderror rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue focus:bg-white transition-all">
                                    @error('eventName')
                                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                    <div>
                                        <label
                                            class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                                            Jenis Pertemuan <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <select wire:model="eventType" required
                                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue appearance-none cursor-pointer">
                                                <option value="">Pilih jenis pertemuan</option>
                                                <option value="corporate">Rapat Internal Manajemen</option>
                                                <option value="presentation">Presentasi Klien &amp; Vendor</option>
                                                <option value="workshop">Workshop &amp; Pelatihan</option>
                                                <option value="seminar">Seminar Eksklusif / FGD</option>
                                            </select>
                                            <i
                                                class="fa-solid fa-chevron-down absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                                        </div>
                                        @error('eventType')
                                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                                            Jumlah Peserta Rapat <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <input type="number" wire:model.live="guestCount" min="1"
                                                max="{{ $room->capacity_max }}"
                                                class="w-full px-4 py-3 bg-slate-50 border @error('guestCount') border-rose-500 bg-rose-50/30 @else border-slate-200 @enderror rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue focus:bg-white transition-all">
                                            <span
                                                class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400">Peserta</span>
                                        </div>
                                        @error('guestCount')
                                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                                        @else
                                            <span class="text-[10px] text-slate-400 mt-1 block">Maksimal:
                                                {{ $room->capacity_max }} peserta.</span>
                                        @enderror
                                    </div>
                                </div>

                                <div>
                                    <label
                                        class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">
                                        Pilihan Tata Letak Meja &amp; Kursi <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                        @foreach ([
        'u_shape' => ['icon' => 'users-rectangle', 'label' => 'U-Shape', 'desc' => 'Interaktif & Presentasi'],
        'boardroom' => ['icon' => 'table', 'label' => 'Boardroom', 'desc' => 'Meja tengah melingkar'],
        'classroom' => ['icon' => 'chalkboard-user', 'label' => 'Classroom', 'desc' => 'Meja berjejer + catatan'],
        'theatre' => ['icon' => 'chair', 'label' => 'Theatre', 'desc' => 'Kursi saja (kapasitas max)'],
    ] as $key => $layout)
                                            <label
                                                class="p-3 rounded-2xl border-2 cursor-pointer flex flex-col items-center text-center transition-all
                                        {{ $tableArrangement === $key ? 'border-mm-blue bg-blue-50/40 shadow-xs' : 'border-slate-200 hover:border-slate-300' }}">
                                                <input type="radio" wire:model.live="tableArrangement"
                                                    value="{{ $key }}" class="hidden">
                                                <i
                                                    class="fa-solid fa-{{ $layout['icon'] }} {{ $tableArrangement === $key ? 'text-mm-blue' : 'text-slate-600' }} text-lg mb-1"></i>
                                                <span
                                                    class="text-xs font-bold text-slate-800">{{ $layout['label'] }}</span>
                                                <span class="text-[10px] text-slate-500">{{ $layout['desc'] }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    @error('tableArrangement')
                                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                    @error('roomLayout')
                                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="pt-2">
                                    <label
                                        class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">
                                        Perlengkapan &amp; Kebutuhan IT Rapat
                                    </label>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                                        <label
                                            class="flex items-center space-x-2 p-3 bg-slate-50 rounded-xl border border-slate-200 cursor-pointer">
                                            <input type="checkbox" wire:model="itRequirements"
                                                value="Proyektor & Layar" class="rounded text-mm-blue">
                                            <span class="text-slate-700 font-medium">Proyektor &amp; Layar</span>
                                        </label>
                                        <label
                                            class="flex items-center space-x-2 p-3 bg-slate-50 rounded-xl border border-slate-200 cursor-pointer">
                                            <input type="checkbox" wire:model="itRequirements"
                                                value="Wireless Mic & Sound" class="rounded text-mm-blue">
                                            <span class="text-slate-700 font-medium">Mic &amp; Sound</span>
                                        </label>
                                        <label
                                            class="flex items-center space-x-2 p-3 bg-slate-50 rounded-xl border border-slate-200 cursor-pointer">
                                            <input type="checkbox" wire:model="itRequirements"
                                                value="Whiteboard & Spidol" class="rounded text-mm-blue">
                                            <span class="text-slate-700 font-medium">Whiteboard</span>
                                        </label>
                                        <label
                                            class="flex items-center space-x-2 p-3 bg-slate-50 rounded-xl border border-slate-200 cursor-pointer">
                                            <input type="checkbox" wire:model="itRequirements"
                                                value="Koneksi LAN Cepat" class="rounded text-mm-blue">
                                            <span class="text-slate-700 font-medium">Kabel LAN / Wi-Fi</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
        @else

            <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-card border border-slate-100">
                <div class="flex items-center space-x-3 pb-4 mb-6 border-b border-slate-100">
                    <div
                        class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-calendar-check text-sm"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-mm-navy">Detail Acara &amp; Konfigurasi Ruang</h2>
                        <p class="text-xs text-slate-500">Bantu tim kami mempersiapkan tata panggung &amp; kursi sesuai
                            konsep Anda.</p>
                    </div>
                </div>

                <div class="space-y-4">

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                            Nama / Tema Acara <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" wire:model="eventName"
                            placeholder="Contoh: Resepsi Pernikahan Agung, Seminar Nasional, Gathering Akbar"
                            class="w-full px-4 py-3 bg-slate-50 border @error('eventName') border-rose-500 bg-rose-50/30 @else border-slate-200 @enderror rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue focus:bg-white transition-all">
                        @error('eventName')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                                Jenis / Kategori Acara <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <select wire:model="eventType" required
                                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue appearance-none cursor-pointer">
                                    <option value="">Pilih jenis acara</option>
                                    <option value="wedding">Pernikahan / Wedding Reception</option>
                                    <option value="corporate">Gathering / Acara Perusahaan</option>
                                    <option value="concert">Konser Musik / Pentas Seni</option>
                                    <option value="seminar">Seminar / Konferensi Akbar</option>
                                    <option value="birthday">Ulang Tahun / Private Party</option>
                                    <option value="graduation">Wisuda / Pelepasan</option>
                                </select>
                                <i
                                    class="fa-solid fa-chevron-down absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                            </div>
                            @error('eventType')
                                <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                                Estimasi Jumlah Hadirin / Tamu <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" wire:model.live="guestCount" min="1"
                                    max="{{ $room->capacity_max }}"
                                    class="w-full px-4 py-3 bg-slate-50 border @error('guestCount') border-rose-500 bg-rose-50/30 @else border-slate-200 @enderror rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue focus:bg-white transition-all">
                                <span
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400">Orang</span>
                            </div>
                            @error('guestCount')
                                <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                            @else
                                <span class="text-[10px] text-slate-400 mt-1 block">Kapasitas maksimal:
                                    {{ $room->capacity_max }} tamu.</span>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">
                            Pilihan Tata Letak (Table &amp; Seat Arrangement) <span class="text-rose-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            @foreach ([
        'banquet' => ['icon' => 'utensils', 'label' => 'Banquet Round', 'desc' => 'Meja bulat + kursi'],
        'theatre' => ['icon' => 'chair', 'label' => 'Theatre Style', 'desc' => 'Berjejer ke panggung'],
        'classroom' => ['icon' => 'chalkboard-user', 'label' => 'Classroom', 'desc' => 'Meja panjang & catatan'],
        'standing' => ['icon' => 'people-arrows', 'label' => 'Standing / Cocktail', 'desc' => 'Maksimum kapasitas'],
    ] as $key => $layout)
                                <label
                                    class="p-3 rounded-2xl border-2 cursor-pointer flex flex-col items-center text-center transition-all
                                        {{ $tableArrangement === $key ? 'border-mm-blue bg-blue-50/40 shadow-xs' : 'border-slate-200 hover:border-slate-300' }}">
                                    <input type="radio" wire:model.live="tableArrangement"
                                        value="{{ $key }}" class="hidden">
                                    <i
                                        class="fa-solid fa-{{ $layout['icon'] }} {{ $tableArrangement === $key ? 'text-mm-blue' : 'text-slate-600' }} text-lg mb-1"></i>
                                    <span class="text-xs font-bold text-slate-800">{{ $layout['label'] }}</span>
                                    <span class="text-[10px] text-slate-500">{{ $layout['desc'] }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('tableArrangement')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        @error('roomLayout')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                            Keterangan Vendor Luar &amp; Rencana Loading Barang <span
                                class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <input type="text" wire:model="vendorNotes"
                            placeholder="Contoh: Vendor dekorasi rekanan 'Pelangi EO', loading mulai H-1 pukul 22.00 WIB"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue focus:bg-white transition-all">
                    </div>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-card border border-slate-100">
            <div class="flex items-center space-x-3 pb-4 mb-4 border-b border-slate-100">
                <div class="w-10 h-10 rounded-2xl bg-cyan-50 text-mm-cyan flex items-center justify-center font-bold">
                    <i class="fa-solid fa-clipboard-list text-sm"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-mm-navy">Catatan Tambahan &amp; Kebutuhan Khusus</h2>
                    <p class="text-xs text-slate-500">Informasikan hal teknis seperti loading vendor luar, genset
                        khusus, dsb.</p>
                </div>
            </div>

            <textarea wire:model="specialNotes" rows="3"
                placeholder="Contoh: Kami akan membawa 1 vendor dekorasi rekanan dari luar. Mohon akses loading dock dibuka mulai pukul 07.00 WIB..."
                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue focus:bg-white transition-all"></textarea>
        </div>

        <div class="lg:hidden">
            <button type="submit"
                class="w-full bg-mm-blue hover:bg-mm-navy text-white font-bold text-sm py-4 rounded-2xl transition-all shadow-lg flex items-center justify-center space-x-2">
                <span>Lanjut Konfirmasi Pesanan</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>
        </div>

        </form>

</div>

<div class="col-span-full w-full min-w-0 lg:col-span-4 sticky top-28 space-y-6">

    <div class="bg-white rounded-3xl p-6 shadow-xl border border-slate-100">
        <div class="border-b border-slate-100 pb-4 mb-4 flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-mm-blue uppercase tracking-wider block mb-0.5">RINGKASAN
                    PESANAN</span>
                <h3 class="text-base font-extrabold text-mm-navy">Detail Reservasi</h3>
            </div>
            <span
                class="bg-emerald-50 text-emerald-700 text-[10px] font-extrabold px-2.5 py-1 rounded-full border border-emerald-200">
                Siap Konfirmasi
            </span>
        </div>

        <div class="flex items-center space-x-3 p-3 bg-slate-50 rounded-2xl mb-4">
            <img src="{{ $room->thumbnailUrl() }}" class="w-14 h-14 rounded-xl object-cover shrink-0"
                alt="{{ $room->name }}">
            <div>
                <h4 class="font-bold text-xs text-mm-navy leading-tight">{{ $room->name }}</h4>
                <span class="text-[11px] text-slate-500 block mt-0.5">{{ $room->category->name }}</span>
                <span class="text-[10px] text-mm-blue font-bold block mt-0.5">
                    <i class="fa-solid fa-shield-check mr-1"></i>Slot Terverifikasi Bebas Bentrok
                </span>
            </div>
        </div>

        <div class="space-y-2.5 text-xs border-b border-slate-100 pb-4 mb-4">
            @if ($isGuestHouse)
                <div class="flex items-center justify-between">
                    <span class="text-slate-400">Check-in:</span>
                    <span class="font-bold text-slate-700">{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}
                        (14:00)</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-400">Check-out:</span>
                    <span class="font-bold text-slate-700">{{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                        (12:00)</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-400">Durasi:</span>
                    <span class="font-bold text-emerald-600">{{ $numberOfDays }} Malam</span>
                </div>
            @else
                <div class="flex items-center justify-between">
                    <span class="text-slate-400">Tanggal Acara:</span>
                    <span class="font-bold text-slate-700"
                        id="dispDate">{{ \Carbon\Carbon::parse($startDate)->format('d F Y') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-400">Sesi Waktu:</span>
                    <span class="font-bold text-slate-700" id="dispSession">
                        {{ $bookingDraft['session_label'] ?? $selectedSession }}
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-400">Durasi:</span>
                    <span class="font-bold text-slate-700">{{ $numberOfDays }} Hari</span>
                </div>
            @endif
            <div class="flex items-center justify-between">
                <span class="text-slate-400">Kapasitas Maks:</span>
                <span class="font-bold text-slate-700">{{ $room->capacity_max }}
                    {{ $isGuestHouse ? 'Orang' : 'Tamu' }}</span>
            </div>
        </div>

        <div class="space-y-2 text-xs border-b border-slate-100 pb-4 mb-4">
            <div class="flex items-center justify-between">
                <span class="text-slate-600">Sewa Dasar Venue</span>
                <span class="font-bold text-slate-800" id="dispBasePrice">Rp
                    {{ number_format($bookingDraft['base_price'] ?? $room->base_price, 0, ',', '.') }}</span>
            </div>
            @if (!$isGuestHouse && ($bookingDraft['addon_total'] ?? 0) > 0)
                <div class="flex items-center justify-between" id="dispAddonRow">
                    <span class="text-slate-600">Paket Tambahan Terpilih</span>
                    <span class="font-bold text-slate-800" id="dispAddonPrice">+ Rp
                        {{ number_format($bookingDraft['addon_total'], 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex items-center justify-between text-slate-400">
                <span>Pajak &amp; Biaya Layanan</span>
                <span class="text-emerald-600 font-bold">Rp 0 (Termasuk)</span>
            </div>
        </div>

        <div class="flex items-baseline justify-between mb-6">
            <div>
                <span class="text-xs text-slate-400 block font-medium">Total Tagihan</span>
                <span class="text-2xl font-extrabold text-mm-navy" id="dispGrandTotal">Rp
                    {{ number_format($bookingDraft['grand_total'] ?? $room->base_price, 0, ',', '.') }}</span>
            </div>
            <span class="text-[11px] text-slate-400">Pembayaran Penuh</span>
        </div>

        <button wire:click="submitForm" type="button" wire:loading.attr="disabled"
            class="w-full bg-mm-blue hover:bg-mm-navy text-white font-bold text-sm py-3.5 rounded-2xl transition-all shadow-md hover:shadow-lg flex items-center justify-center space-x-2 disabled:opacity-50">
            <span wire:loading.remove wire:target="submitForm">Lanjut Konfirmasi Pesanan</span>
            <span wire:loading wire:target="submitForm"><i
                    class="fa-solid fa-spinner fa-spin mr-2"></i>Memproses...</span>
            <i wire:loading.remove wire:target="submitForm" class="fa-solid fa-arrow-right text-xs"></i>
        </button>

        <div class="mt-4 pt-4 border-t border-slate-100 text-[11px] text-slate-500 space-y-1.5">
            <div class="flex items-center space-x-1.5 text-slate-600 font-medium">
                <i class="fa-solid fa-lock text-emerald-500 text-xs"></i>
                <span>Kunci slot sementara 15 menit di langkah berikutnya</span>
            </div>
            <div class="flex items-center space-x-1.5 text-slate-600 font-medium">
                <i class="fa-solid fa-circle-check text-blue-500 text-xs"></i>
                <span>Jadwal langsung tercatat di sistem setelah pembayaran</span>
            </div>
        </div>
    </div>

</div>

</div>
</section>
</div>
