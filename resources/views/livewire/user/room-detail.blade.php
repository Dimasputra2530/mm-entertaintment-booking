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

                <div class="flex items-center space-x-3 text-mm-blue">
                    <div
                        class="w-9 h-9 rounded-full bg-mm-blue text-white flex items-center justify-center font-bold text-sm shadow-md shrink-0">
                        2
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold tracking-wider block text-mm-blue">Langkah 2</span>
                        <span class="text-xs sm:text-sm font-bold text-mm-navy leading-none">Detail & Jadwal</span>
                    </div>
                </div>

                <div class="flex items-center space-x-3 text-slate-400 hidden md:flex">
                    <div
                        class="w-9 h-9 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center font-bold text-sm shrink-0">
                        3
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold tracking-wider block text-slate-400">Langkah
                            3</span>
                        <span class="text-xs sm:text-sm font-bold text-slate-600 leading-none">Isi Formulir</span>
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
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <div class="lg:col-span-8 space-y-8">

                <div class="bg-white rounded-3xl p-4 sm:p-6 shadow-card border border-slate-100">

                    <div class="relative h-[280px] sm:h-[400px] rounded-2xl overflow-hidden mb-4 shadow-inner">
                        <img id="mainImage" src="{{ $room->galleryImageUrls()[0] }}" alt="{{ $room->name }}"
                            class="w-full h-full object-cover transition-all duration-500">

                        <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                            <span
                                class="bg-mm-navy/90 text-white text-xs font-bold px-3 py-1.5 rounded-full backdrop-blur-md flex items-center space-x-1.5 shadow">
                                <i
                                    class="fa-solid fa-{{ $room->category->slug === 'guesthouse' ? 'bed' : ($room->category->slug === 'meeting' ? 'users-rectangle' : 'landmark') }} text-{{ $room->category->slug === 'guesthouse' ? 'pink-300' : ($room->category->slug === 'meeting' ? 'indigo-300' : 'cyan-300') }}"></i>
                                <span id="badgeCategory">{{ $room->category->name }}</span>
                            </span>
                            <span
                                class="bg-emerald-500/90 text-white text-xs font-bold px-3 py-1.5 rounded-full backdrop-blur-md flex items-center space-x-1.5 shadow">
                                <i class="fa-solid fa-circle-check text-xs"></i>
                                <span>Tersedia untuk Dipesan</span>
                            </span>
                        </div>

                        <div
                            class="absolute bottom-4 right-4 bg-black/60 backdrop-blur-md text-white text-xs px-3.5 py-1.5 rounded-full flex items-center space-x-2">
                            <i class="fa-solid fa-camera text-xs"></i>
                            <span>Lihat {{ count($room->galleryImageUrls()) }} Foto Ruangan</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-4 gap-3">
                        @foreach ($room->galleryImageUrls() as $index => $imageUrl)
                            <button onclick="setMainImage('{{ $imageUrl }}')"
                                class="thumb-btn hover:opacity-80 rounded-xl overflow-hidden h-20 sm:h-24 transition-all {{ $index === 0 ? 'ring-2 ring-mm-blue' : '' }}"
                                data-index="{{ $index }}">
                                <img src="{{ $imageUrl }}" class="w-full h-full object-cover"
                                    alt="Foto {{ $index + 1 }} {{ $room->name }}">
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-card border border-slate-100">
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
                        <div>
                            <span class="text-xs font-bold text-mm-blue uppercase tracking-wider block mb-1">MM
                                ENTERTAINMENT CENTER</span>
                            <h1 class="text-2xl sm:text-3xl font-extrabold text-mm-navy" id="roomTitle">
                                {{ $room->name }}</h1>
                            <p class="text-xs text-slate-500 mt-1">
                                <i class="fa-solid fa-location-dot text-mm-blue mr-1"></i> Kompleks Gedung MM
                                Entertainment, Indramayu, Jawa Barat
                            </p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div
                                class="bg-amber-50 border border-amber-200 px-3.5 py-2 rounded-2xl flex items-center space-x-2">
                                <i class="fa-solid fa-star text-amber-500 text-sm"></i>
                                <div>
                                    @if ($room->published_reviews_count)
                                        <span class="text-xs font-extrabold text-slate-800">{{ number_format($room->published_reviews_avg_rating, 1) }} / 5.0</span>
                                        <span class="text-[10px] text-slate-400 block">{{ $room->published_reviews_count }} ulasan</span>
                                    @else
                                        <span class="text-xs font-extrabold text-slate-800">Belum ada ulasan</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 py-6 border-b border-slate-100">
                        <div class="bg-slate-50 rounded-2xl p-4 text-center">
                            <i class="fa-solid fa-users text-mm-blue text-lg mb-1"></i>
                            <span class="text-[11px] text-slate-400 block font-medium">Kapasitas Maks</span>
                            <span class="text-sm font-extrabold text-mm-navy">{{ $room->capacity_max }}
                                {{ $room->capacity_max > 50 ? 'Tamu' : 'Orang' }}</span>
                        </div>
                        <div class="bg-slate-50 rounded-2xl p-4 text-center">
                            <i class="fa-solid fa-ruler-combined text-indigo-500 text-lg mb-1"></i>
                            <span class="text-[11px] text-slate-400 block font-medium">Dimensi Ruang</span>
                            <span
                                class="text-sm font-extrabold text-mm-navy">{{ $room->size_sqm ? number_format($room->size_sqm, 1) . ' m²' : '-' }}</span>
                        </div>
                        <div class="bg-slate-50 rounded-2xl p-4 text-center">
                            <i class="fa-solid fa-calendar-check text-cyan-500 text-lg mb-1"></i>
                            <span class="text-[11px] text-slate-400 block font-medium">Skema Sewa</span>
                            <span class="text-sm font-extrabold text-mm-navy">
                                {{ $room->category->scheme->label() }}
                            </span>
                        </div>
                    </div>

                    <div class="pt-6">
                        <h3 class="text-base font-bold text-mm-navy mb-3">Tentang Ruangan Ini</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                            {{ $room->description ?: 'Ruangan ' . $room->name . ' dengan fasilitas lengkap untuk kebutuhan acara Anda. Dilengkapi dengan berbagai fasilitas modern dan nyaman untuk kepuasan tamu undangan Anda.' }}
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-card border border-slate-100">
                    <div class="mb-5">
                        <h3 class="text-lg sm:text-xl font-bold text-mm-navy">Ulasan Pelanggan</h3>
                        <p class="text-xs text-slate-500 mt-1">Ulasan yang telah disetujui untuk ruangan ini.</p>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse ($room->publishedReviews as $review)
                            <article class="py-4 first:pt-0 last:pb-0">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-sm font-bold text-slate-700">{{ $review->customer->name }}</p>
                                    <span class="text-xs text-slate-400">{{ $review->created_at->format('d M Y') }}</span>
                                </div>
                                <div class="flex items-center gap-1 mt-1" aria-label="Rating {{ $review->rating }} dari 5">
                                    @for ($star = 1; $star <= 5; $star++)
                                        <i class="fa-solid fa-star text-xs {{ $star <= $review->rating ? 'text-amber-400' : 'text-slate-200' }}"></i>
                                    @endfor
                                </div>
                                @if ($review->comment)
                                    <p class="text-sm text-slate-600 mt-2">{{ $review->comment }}</p>
                                @endif
                            </article>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada ulasan untuk ruangan ini.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-card border border-slate-100">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <span class="text-xs font-bold text-mm-blue uppercase tracking-wider block mb-1">SPESIFIKASI
                                INCLUDED</span>
                            <h3 class="text-lg sm:text-xl font-bold text-mm-navy">Fasilitas Standar Sudah Termasuk</h3>
                        </div>
                        <span class="text-xs text-slate-400">Semua siap pakai hari-H</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($room->facilities as $facility)
                            <div
                                class="flex items-start space-x-3.5 p-3.5 rounded-2xl bg-slate-50/80 border border-slate-100">
                                <div
                                    class="w-10 h-10 rounded-xl {{ $this->getFacilityBgColor($facility->name) }} {{ $this->getFacilityTextColor($facility->name) }} flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-{{ $this->getFacilityIcon($facility->name) }} text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-xs text-slate-800">{{ $facility->name }}</h4>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Fasilitas standar yang sudah termasuk
                                        dalam paket sewa.</p>
                                </div>
                            </div>
                        @endforeach
                        @if ($room->facilities->isEmpty())
                            <div class="col-span-2 text-center py-8 text-slate-500">
                                <i class="fa-solid fa-box-open text-3xl mb-2"></i>
                                <p>Fasilitas standar akan disesuaikan dengan jenis ruangan.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div id="jadwalSection"
                    class="bg-white rounded-3xl p-6 sm:p-8 shadow-card border border-slate-100 scroll-mt-28">

                    <div
                        class="flex flex-col md:flex-row md:items-center justify-between pb-6 border-b border-slate-100 gap-4">

                        <div class="space-y-1">
                            <div class="flex items-center flex-wrap gap-2">
                                <span class="text-xs font-bold text-mm-blue uppercase tracking-wider whitespace-nowrap">
                                    CEK JADWAL REAL-TIME
                                </span>
                            </div>
                            <h3 class="text-lg sm:text-xl font-extrabold text-mm-navy leading-tight">
                                Pilih Tanggal
                            </h3>
                            <p class="text-xs text-slate-500">
                                Pilih tanggal hijau yang tersedia untuk melanjutkan pesanan.
                            </p>
                        </div>

                        <div
                            class="flex items-center flex-wrap gap-x-4 gap-y-2 bg-slate-50 sm:bg-transparent p-3 sm:p-0 rounded-xl border border-slate-100 sm:border-0">
                            <div class="flex items-center space-x-1.5 whitespace-nowrap">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                                <span class="text-slate-600 text-xs font-medium">Tersedia</span>
                            </div>
                            <div class="flex items-center space-x-1.5 whitespace-nowrap">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-400 shrink-0"></span>
                                <span class="text-slate-600 text-xs font-medium">Sebagian / Ditahan</span>
                            </div>
                            <div class="flex items-center space-x-1.5 whitespace-nowrap">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-500 shrink-0"></span>
                                <span class="text-slate-600 text-xs font-medium">Penuh</span>
                            </div>
                            <div class="flex items-center space-x-1.5 whitespace-nowrap">
                                <span class="w-2.5 h-2.5 rounded-full bg-slate-300 shrink-0"></span>
                                <span class="text-slate-600 text-xs font-medium">Diblokir</span>
                            </div>
                        </div>

                    </div>

                    <div class="pt-6">
                        @if ($this->isGuestHouse())
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                                <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4">
                                    <span class="text-xs font-bold text-slate-500 block mb-1">Check-in (Mulai)</span>
                                    <span
                                        class="text-lg font-extrabold text-mm-navy">{{ Carbon\Carbon::parse($startDate ?: Carbon::tomorrow())->format('d M Y') }}</span>
                                    <span class="text-[11px] text-mm-blue font-bold block mt-0.5">Pukul 14:00
                                        WIB</span>
                                </div>
                                <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4">
                                    <span class="text-xs font-bold text-slate-500 block mb-1">Check-out
                                        (Selesai)</span>
                                    <span
                                        class="text-lg font-extrabold text-mm-navy">{{ Carbon\Carbon::parse($endDate ?: Carbon::tomorrow()->addDay())->format('d M Y') }}</span>
                                    <span class="text-[11px] text-mm-blue font-bold block mt-0.5">Pukul 12:00
                                        WIB</span>
                                </div>
                            </div>
                            <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-3 mb-6 text-center">
                                <span class="text-xs font-bold text-emerald-700">Durasi Menginap: <span
                                        class="text-lg font-black text-emerald-600">{{ $numberOfDays }}</span>
                                    Malam</span>
                            </div>
                        @else
                            <div
                                class="bg-blue-50 border border-blue-200 rounded-2xl p-4 mb-4 flex items-center justify-between">
                                <div>
                                    <span class="text-xs font-bold text-slate-500 block mb-1">Tanggal Acara
                                        Dipilih</span>
                                    <span
                                        class="text-lg font-extrabold text-mm-navy">{{ Carbon\Carbon::parse($startDate ?: Carbon::tomorrow())->format('d F Y') }}</span>
                                </div>
                                <span
                                    class="bg-white text-mm-blue border border-blue-200 text-xs font-bold px-3 py-1.5 rounded-xl shadow-sm">
                                    1 Hari Acara
                                </span>
                            </div>
                        @endif

                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-2">
                                <i class="fa-regular fa-calendar text-mm-blue"></i>
                                <h4 class="font-extrabold text-base text-mm-navy" id="calMonthYear">
                                    {{ Carbon\Carbon::createFromFormat('Y-m', $calendarMonth ?: Carbon\Carbon::tomorrow()->format('Y-m'))->translatedFormat('F Y') }}
                                </h4>
                            </div>
                            <div class="flex items-center space-x-2">
                                <button type="button" wire:click="prevMonth"
                                    class="w-8 h-8 rounded-xl border border-slate-200 hover:bg-slate-100 flex items-center justify-center text-slate-600 transition-colors">
                                    <i class="fa-solid fa-chevron-left text-xs"></i>
                                </button>
                                <button type="button" wire:click="nextMonth"
                                    class="w-8 h-8 rounded-xl border border-slate-200 hover:bg-slate-100 flex items-center justify-center text-slate-600 transition-colors">
                                    <i class="fa-solid fa-chevron-right text-xs"></i>
                                </button>
                            </div>
                        </div>

                        <div
                            class="grid grid-cols-7 gap-1 sm:gap-2 text-center text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">
                            <div>Min</div>
                            <div>Sen</div>
                            <div>Sel</div>
                            <div>Rab</div>
                            <div>Kam</div>
                            <div>Jum</div>
                            <div>Sab</div>
                        </div>

                        <div id="calendarDaysGrid" class="grid grid-cols-7 gap-1 sm:gap-2 text-center">
                            @php
                                $activeMonth = Carbon\Carbon::createFromFormat(
                                    'Y-m',
                                    $calendarMonth ?: Carbon\Carbon::tomorrow()->format('Y-m'),
                                )->startOfMonth();
                                $daysInMonth = $activeMonth->daysInMonth;
                                $firstDayOfWeek = $activeMonth->dayOfWeek; // 0 = Sunday
                                $bookedDays = $calendarData['booked'] ?? [];
                                $pendingDays = $calendarData['pending'] ?? [];
                                $blockedDays = $calendarData['blocked'] ?? [];
                                $partialDays = $calendarData['partial'] ?? [];
                                $today = Carbon\Carbon::today()->format('Y-m-d');
                            @endphp

                            @for ($i = 0; $i < $firstDayOfWeek; $i++)
                                <div class="aspect-square"></div>
                            @endfor

                            @for ($day = 1; $day <= $daysInMonth; $day++)
                                @php
                                    $dateStr = $activeMonth->copy()->day($day)->format('Y-m-d');
                                    $isBooked = in_array($dateStr, $bookedDays);
                                    $isPending = in_array($dateStr, $pendingDays);
                                    $isBlocked = in_array($dateStr, $blockedDays);
                                    $isPartial = in_array($dateStr, $partialDays) && !$isBooked;
                                    $isPast = $dateStr < $today;

                                    $isSelected = $dateStr === $startDate;
                                    $isEndDate = $this->isGuestHouse() && $selectingCheckIn && $dateStr === $endDate;
                                    $isInRange =
                                        $this->isGuestHouse() &&
                                        $selectingCheckIn &&
                                        ($dateStr > $startDate && $dateStr < $endDate);

                                    $isDisabled = $isPast || $isBlocked || ($isBooked && !$this->isGuestHouse());
                                @endphp

                                <button type="button"
                                    @if (!$isDisabled) wire:click="selectDate('{{ $dateStr }}')" @else disabled @endif
                                    class="cal-day aspect-square flex flex-col items-center justify-center rounded-xl text-xs sm:text-sm font-semibold transition-all relative
                                    @if ($isSelected || $isEndDate) bg-mm-blue text-white shadow-md font-black
                                    @elseif($isInRange)
                                        bg-blue-50 border border-mm-blue text-mm-blue font-bold
                                    @elseif($isPast)
                                        bg-slate-100 text-slate-300 cursor-not-allowed
                                    @elseif($isBlocked)
                                        bg-slate-200 text-slate-500 cursor-not-allowed
                                    @elseif($isBooked)
                                        bg-rose-100 text-rose-600 cursor-not-allowed
                                    @elseif($isPending)
                                        bg-amber-100 text-amber-700 hover:bg-amber-200 cursor-pointer
                                    @elseif($isPartial)
                                        bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 cursor-pointer
                                    @else
                                        bg-emerald-50 text-emerald-700 hover:bg-emerald-100 cursor-pointer @endif">
                                    <span>{{ $day }}</span>
                                    @if ($isBlocked)
                                        <span class="text-[9px] text-slate-500"><i class="fa-solid fa-ban"></i></span>
                                    @elseif($isBooked)
                                        <span class="text-[9px] text-rose-500"><i class="fa-solid fa-lock"></i></span>
                                    @elseif($isPending)
                                        <span class="text-[9px] text-amber-500"><i
                                                class="fa-solid fa-clock"></i></span>
                                    @elseif($isPartial)
                                        <span class="text-[8px] text-amber-600 font-bold leading-none">Sesi</span>
                                    @endif
                                </button>
                            @endfor
                        </div>
                    </div>

                    @if ($this->isEventHall())
                        <div class="mt-8 pt-6 border-t border-slate-100">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-bold text-sm text-mm-navy">Pilih Sesi Waktu Acara:</h4>
                                <span class="text-xs text-mm-blue font-bold"
                                    id="selectedDateLabel">{{ Carbon\Carbon::parse($startDate ?: Carbon\Carbon::tomorrow())->translatedFormat('d F Y') }}</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3" id="sessionContainer">
                                @foreach ($availableSessions as $key => $session)
                                    @php
                                        $bookedInDate = $calendarData['bookedSessions'][$startDate] ?? [];
                                        $isSessionBooked =
                                            in_array($key, $bookedInDate) || in_array('full_day', $bookedInDate);
                                    @endphp
                                    <button type="button"
                                        @if (!$isSessionBooked) wire:click="selectSession('{{ $key }}')" @else disabled @endif
                                        id="sesi-{{ $key }}"
                                        class="session-btn p-3.5 rounded-2xl border-2 transition-all relative text-left
                                @if ($isSessionBooked) border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed opacity-75
                                @elseif($selectedSession === $key)
                                    border-mm-blue bg-blue-50/50 shadow-sm
                                @else
                                    border-slate-200 hover:border-mm-blue bg-white @endif">
                                        <div class="flex items-center justify-between mb-1">
                                            <span
                                                class="text-xs font-bold text-mm-navy">{{ $session['label'] }}</span>
                                            <span
                                                class="w-2 h-2 rounded-full {{ $isSessionBooked ? 'bg-rose-500' : ($selectedSession === $key ? 'bg-mm-blue' : 'bg-emerald-500') }}"></span>
                                        </div>
                                        <span class="text-[11px] text-slate-500 block">{{ $session['start'] }} -
                                            {{ $session['end'] }} WIB</span>
                                        @if (isset($session['extra_price']) && $session['extra_price'] > 0)
                                            <span class="text-xs font-extrabold text-slate-700 mt-1 block">+ Rp
                                                {{ number_format($session['extra_price'], 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-xs font-extrabold text-mm-blue mt-1 block">Termasuk
                                                Standar</span>
                                        @endif
                                        @if ($isSessionBooked)
                                            <span
                                                class="absolute -top-2 right-3 bg-rose-500 text-white text-[9px] font-bold px-2 py-0.5 rounded-full">Sudah
                                                Terisi</span>
                                        @elseif($selectedSession === $key)
                                            <span
                                                class="absolute -top-2 right-3 bg-mm-blue text-white text-[9px] font-bold px-2 py-0.5 rounded-full">Pilihan</span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @elseif($this->isMeetingRoom())
                        <div class="mt-8 pt-6 border-t border-slate-100">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-bold text-sm text-mm-navy">Pilih Paket Durasi Rapat:</h4>
                                <span class="text-xs text-mm-blue font-bold"
                                    id="selectedDateLabel">{{ Carbon\Carbon::parse($startDate ?: Carbon\Carbon::tomorrow())->translatedFormat('d F Y') }}</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3" id="sessionContainer">
                                @foreach ($availableSessions as $key => $block)
                                    @php
                                        $bookedInDate = $calendarData['bookedSessions'][$startDate] ?? [];
                                        $isSessionBooked =
                                            in_array($key, $bookedInDate) || in_array('full_day', $bookedInDate);
                                    @endphp
                                    <button type="button"
                                        @if (!$isSessionBooked) wire:click="selectSession('{{ $key }}')" @else disabled @endif
                                        id="sesi-{{ $key }}"
                                        class="session-btn p-3.5 rounded-2xl border-2 transition-all relative text-left
                                @if ($isSessionBooked) border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed opacity-75
                                @elseif($selectedSession === $key)
                                    border-mm-blue bg-blue-50/50 shadow-sm
                                @else
                                    border-slate-200 hover:border-mm-blue bg-white @endif">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="text-xs font-bold text-mm-navy">{{ $block['label'] }}</span>
                                            <span
                                                class="w-2 h-2 rounded-full {{ $isSessionBooked ? 'bg-rose-500' : ($selectedSession === $key ? 'bg-mm-blue' : 'bg-emerald-500') }}"></span>
                                        </div>
                                        <span class="text-[11px] text-slate-500 block">{{ $block['duration_hours'] }}
                                            Jam</span>
                                        <span class="text-xs font-extrabold text-mm-blue mt-1 block">Rp
                                            {{ number_format($room->base_price * $block['duration_hours'], 0, ',', '.') }}</span>
                                        @if ($isSessionBooked)
                                            <span
                                                class="absolute -top-2 right-3 bg-rose-500 text-white text-[9px] font-bold px-2 py-0.5 rounded-full">Sudah
                                                Terisi</span>
                                        @elseif($selectedSession === $key)
                                            <span
                                                class="absolute -top-2 right-3 bg-mm-blue text-white text-[9px] font-bold px-2 py-0.5 rounded-full">Pilihan</span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                            @if ($selectedSession === 'hourly')
                                <div
                                    class="mt-4 p-4 bg-slate-50 border border-slate-200 rounded-2xl flex items-center space-x-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Jam Sewa (1-8
                                            Jam):</label>
                                        <span class="text-[11px] text-slate-500">Mulai pukul 09:00 WIB</span>
                                    </div>
                                    <input type="number" wire:model.live="hourCount" min="1" max="8"
                                        class="w-24 px-3 py-2 border border-slate-300 rounded-xl font-bold text-center text-sm focus:border-mm-blue focus:outline-none" />
                                </div>
                            @endif
                        </div>
                    @elseif($this->isGuestHouse())
                        <div class="mt-8 pt-6 border-t border-slate-100">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-bold text-sm text-mm-navy">Informasi Jam Menginap Guest House:</h4>
                            </div>
                            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4">
                                <div class="grid grid-cols-2 gap-4 text-center">
                                    <div class="p-3 bg-white rounded-xl shadow-xs">
                                        <span class="text-xs font-bold text-slate-400 block mb-1">Check-in</span>
                                        <span class="text-sm font-extrabold text-mm-navy"
                                            id="confDate">{{ Carbon\Carbon::parse($startDate ?: Carbon\Carbon::tomorrow())->format('d M Y') }}</span>
                                        <span class="text-[11px] text-emerald-600 font-bold block mt-1">14:00
                                            WIB</span>
                                    </div>
                                    <div class="p-3 bg-white rounded-xl shadow-xs">
                                        <span class="text-xs font-bold text-slate-400 block mb-1">Check-out</span>
                                        <span
                                            class="text-sm font-extrabold text-mm-navy">{{ Carbon\Carbon::parse($endDate ?: Carbon\Carbon::tomorrow()->addDay())->format('d M Y') }}</span>
                                        <span class="text-[11px] text-rose-600 font-bold block mt-1">12:00 WIB</span>
                                    </div>
                                </div>
                                <p class="text-xs text-blue-700 text-center mt-3 font-medium">Kamar bersih siap pakai.
                                    Check-in mulai 14.00 WIB dan check-out maksimal 12.00 WIB hari kepulangan.</p>
                            </div>
                        </div>
                    @endif

                    @if (in_array($room->category->slug, ['meeting-room', 'event-hall', 'meeting', 'hall']) && $addonPackages->count() > 0)
                        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-card border border-slate-100 mt-8">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <span
                                        class="text-xs font-bold text-mm-blue uppercase tracking-wider block mb-1">PAKET
                                        TAMBAHAN (OPSIONAL)</span>
                                    <h3 class="text-lg sm:text-xl font-bold text-mm-navy">Tingkatkan Layanan Acara Anda
                                    </h3>
                                </div>
                                <span class="text-xs text-slate-400">Pilih jika dibutuhkan</span>
                            </div>

                            <div class="space-y-3">
                                @foreach ($addonPackages as $addon)
                                    <label
                                        class="flex items-start justify-between p-4 rounded-2xl border border-slate-200 hover:border-mm-blue/50 cursor-pointer transition-colors bg-white hover:bg-slate-50/50">
                                        <div class="flex items-start space-x-3">
                                            <input type="checkbox" wire:model="selectedAddons"
                                                value="{{ $addon->id }}"
                                                class="mt-1 w-4 h-4 text-mm-blue rounded border-slate-300 focus:ring-mm-blue">
                                            <div>
                                                <span
                                                    class="font-bold text-xs sm:text-sm text-slate-800 block">{{ $addon->name }}</span>
                                                <span
                                                    class="text-[11px] text-slate-500 block mt-0.5">{{ $addon->description }}</span>
                                            </div>
                                        </div>
                                        <span
                                            class="text-xs sm:text-sm font-extrabold text-mm-navy whitespace-nowrap ml-3">+
                                            Rp {{ number_format($addon->price, 0, ',', '.') }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>

            </div>

            <div class="lg:col-span-4 sticky top-28 space-y-6">

                <div class="bg-white rounded-3xl p-6 shadow-xl border border-slate-100">
                    <div class="border-b border-slate-100 pb-4 mb-4">
                        <span class="text-[11px] font-bold text-mm-blue uppercase tracking-wider block mb-1">RINGKASAN
                            ESTIMASI BIAYA</span>
                        <h3 class="text-lg font-extrabold text-mm-navy">Pemesanan Anda</h3>
                    </div>

                    <div class="flex items-center space-x-3 p-3 bg-slate-50 rounded-2xl mb-4">
                        <img src="{{ $room->thumbnailUrl() }}" class="w-14 h-14 rounded-xl object-cover"
                            alt="{{ $room->name }}">
                        <div>
                            <h4 class="font-bold text-xs text-mm-navy leading-tight">{{ $room->name }}</h4>
                            <span class="text-[11px] text-slate-500 block mt-0.5">{{ $room->category->name }}</span>
                            <span class="text-[10px] text-emerald-600 font-bold block mt-0.5">
                                <i class="fa-solid fa-calendar-check mr-1"></i>Slot Tersedia
                            </span>
                        </div>
                    </div>

                    <div class="space-y-3 text-xs border-b border-slate-100 pb-4 mb-4">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400">Tanggal Mulai:</span>
                            <span
                                class="font-bold text-slate-700">{{ Carbon\Carbon::parse($startDate ?: Carbon\Carbon::tomorrow())->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400">Tanggal Selesai:</span>
                            <span
                                class="font-bold text-slate-700">{{ Carbon\Carbon::parse($endDate ?: Carbon\Carbon::tomorrow()->addDay())->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400">Durasi:</span>
                            <span class="font-bold text-slate-700">{{ $numberOfDays }}
                                {{ $this->isGuestHouse() ? 'Malam' : 'Hari' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400">Waktu / Sesi:</span>
                            <span class="font-bold text-slate-700">
                                @if ($this->isEventHall())
                                    {{ $availableSessions[$selectedSession]['label'] ?? 'Pilih Sesi' }}
                                @elseif($this->isMeetingRoom())
                                    {{ $availableSessions[$selectedSession]['label'] ?? 'Pilih Durasi' }}
                                @else
                                    Per Malam (Check-in 14:00, Check-out 12:00)
                                @endif
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400">Kapasitas Maks:</span>
                            <span class="font-bold text-slate-700">{{ $room->capacity_max }}
                                {{ $room->capacity_max > 50 ? 'Tamu' : 'Orang' }}</span>
                        </div>
                    </div>

                    <div class="space-y-2 text-xs border-b border-slate-100 pb-4 mb-4">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-600">
                                Sewa Dasar Ruangan
                                @if ($this->isGuestHouse())
                                    <span class="text-slate-400"> ({{ $numberOfDays }} x malam)</span>
                                @elseif($this->isMeetingRoom())
                                    <span class="text-slate-400"> ({{ $numberOfDays }} x hari,
                                        {{ $selectedSession === 'hourly' ? $hourCount : $availableSessions[$selectedSession]['duration_hours'] ?? 4 }}
                                        jam)</span>
                                @else
                                    <span class="text-slate-400"> ({{ $numberOfDays }} x hari)</span>
                                @endif
                            </span>
                            <span class="font-bold text-slate-800">
                                Rp {{ number_format($grandTotal - $sessionExtra - $addonTotal, 0, ',', '.') }}
                            </span>
                        </div>
                        @if (
                            $this->isEventHall() &&
                                isset($availableSessions[$selectedSession]['extra_price']) &&
                                $availableSessions[$selectedSession]['extra_price'] > 0)
                            <div class="flex items-center justify-between" id="sessionExtraRow">
                                <span class="text-slate-600">Biaya Sesi Prime</span>
                                <span class="font-bold text-slate-800">+ Rp
                                    {{ number_format($availableSessions[$selectedSession]['extra_price'], 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if ($addonTotal > 0)
                            <div class="flex items-center justify-between" id="addonTotalRow">
                                <span class="text-slate-600">Total Paket Tambahan</span>
                                <span class="font-bold text-slate-800">+ Rp
                                    {{ number_format($addonTotal, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="flex items-center justify-between text-slate-400">
                            <span>Biaya Layanan & Kebersihan</span>
                            <span class="text-emerald-600 font-bold">Gratis (Termasuk)</span>
                        </div>
                    </div>

                    <div class="flex items-baseline justify-between mb-6">
                        <div>
                            <span class="text-xs text-slate-400 block font-medium">Total Estimasi</span>
                            <span class="text-2xl font-extrabold text-mm-navy">Rp
                                {{ number_format($grandTotal, 0, ',', '.') }}</span>
                        </div>
                        <span class="text-[11px] text-slate-400">Sebelum PPN 0%</span>
                    </div>

                    <button wire:click="proceedToForm"
                        class="w-full bg-mm-blue hover:bg-mm-navy text-white font-bold text-sm py-3.5 rounded-2xl transition-all shadow-md hover:shadow-lg flex items-center justify-center space-x-2">
                        <span>Lanjut Isi Form Pesanan</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>

                    <p class="text-[11px] text-slate-400 text-center mt-3 flex items-center justify-center space-x-1">
                        <i class="fa-solid fa-shield-halved text-emerald-500"></i>
                        <span>Slot Anda akan dikunci saat proses checkout</span>
                    </p>
                </div>

                <div class="bg-indigo-50/80 border border-indigo-100 rounded-2xl p-4 text-xs">
                    <div class="flex items-center space-x-2.5 mb-1.5 text-mm-navy font-bold">
                        <i class="fa-solid fa-headset text-mm-blue"></i>
                        <span>Butuh Bantuan Jadwal Khusus?</span>
                    </div>
                    <p class="text-slate-600 text-[11px] leading-relaxed mb-3">
                        Untuk sewa multi-hari atau sesi custom subuh/tengah malam, hubungi Customer Support kami.
                    </p>
                    <a href="https://wa.me/6285943578622" target="_blank"
                        class="inline-flex items-center space-x-1.5 font-bold text-mm-blue hover:underline text-[11px]">
                        <i class="fa-brands fa-whatsapp"></i>
                        <span>Chat WhatsApp CS MM</span>
                    </a>
                </div>

            </div>

        </div>
    </section>

    @push('scripts')
        <script>
            // Main image switcher
            function setMainImage(src) {
                document.getElementById('mainImage').src = src;
                document.querySelectorAll('.thumb-btn').forEach(b => {
                    b.classList.remove('ring-2', 'ring-mm-blue');
                });
                event.target.closest('.thumb-btn')?.classList.add('ring-2', 'ring-mm-blue');
            }

            // Highlight first thumbnail button initially
            document.addEventListener('DOMContentLoaded', () => {
                const firstThumbBtn = document.querySelector('.thumb-btn[data-index="0"]');
                if (firstThumbBtn) {
                    firstThumbBtn.classList.add('ring-2', 'ring-mm-blue');
                }
            });

            // Calendar day hover effects
            document.addEventListener('livewire:navigated', () => {
                document.querySelectorAll('.cal-day').forEach(day => {
                    day.addEventListener('mouseenter', () => {
                        if (!day.classList.contains('cursor-not-allowed')) {
                            day.style.transform = 'scale(1.06)';
                        }
                    });
                    day.addEventListener('mouseleave', () => {
                        day.style.transform = 'scale(1)';
                    });
                });
            });
        </script>
    @endpush
</div>
