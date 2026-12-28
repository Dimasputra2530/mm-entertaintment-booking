<div>

    <section class="pt-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
        <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-card border border-slate-100">
            <div class="grid grid-cols-2 md:grid-cols-5 gap-3 items-center">

                <div class="flex items-center space-x-3 text-mm-blue">
                    <div
                        class="w-9 h-9 rounded-full bg-mm-blue text-white flex items-center justify-center font-bold text-sm shadow-md shrink-0">
                        1
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold tracking-wider block text-mm-blue">Langkah 1</span>
                        <span class="text-xs sm:text-sm font-bold text-mm-navy leading-none">Pilih Ruangan</span>
                    </div>
                </div>

                <div class="flex items-center space-x-3 text-slate-400">
                    <div
                        class="w-9 h-9 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center font-bold text-sm shrink-0">
                        2
                    </div>
                    <div class="hidden sm:block">
                        <span class="text-[10px] uppercase font-bold tracking-wider block text-slate-400">Langkah
                            2</span>
                        <span class="text-xs sm:text-sm font-bold text-slate-600 leading-none">Detail &amp;
                            Jadwal</span>
                    </div>
                </div>

                <div class="hidden md:flex items-center space-x-3 text-slate-400">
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

                <div class="hidden md:flex items-center space-x-3 text-slate-400">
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

                <div class="hidden md:flex items-center space-x-3 text-slate-400">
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

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
        <div
            class="relative bg-mm-navy rounded-3xl p-6 sm:p-10 md:p-12 text-white shadow-xl overflow-hidden">

            <div class="absolute -top-20 -right-20 w-80 h-80 bg-mm-blue/20 rounded-full blur-3xl pointer-events-none">
            </div>
            <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-mm-cyan/15 rounded-full blur-3xl pointer-events-none">
            </div>

            <div class="relative z-10 max-w-3xl">
                <span
                    class="inline-flex items-center space-x-2 bg-white/10 backdrop-blur-md text-mm-cyan text-xs font-bold px-3.5 py-1.5 rounded-full mb-3">
                    <i class="fa-solid fa-hotel text-xs"></i>
                    <span>KATALOG VENUE &amp; RUANGAN MM ENTERTAINMENT</span>
                </span>
                <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight leading-tight mb-3">
                    Pilih Venue &amp; Ruangan Sesuai Kebutuhan Acara Anda
                </h1>
                <p class="text-slate-300 text-xs sm:text-sm leading-relaxed">
                    Cek ketersediaan jadwal terintegrasi secara langsung, bandingkan fasilitas, dan lakukan pemesanan
                    online instan dengan konfirmasi otomatis.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8 pt-6 border-t border-white/10">

                <button type="button" wire:click="setCategoryFilter('event-hall')"
                    class="category-card text-left p-4 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/15 transition-all flex items-center space-x-3.5 group {{ $activeCategory === 'event-hall' ? 'ring-2 ring-mm-cyan bg-white/20' : '' }}">
                    <div
                        class="w-12 h-12 rounded-xl bg-mm-cyan/20 text-mm-cyan flex items-center justify-center text-xl shrink-0 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-landmark"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-white">Function &amp; Event Hall</h4>
                        <span class="text-xs text-slate-300">Pernikahan, Konser, Gathering</span>
                    </div>
                </button>

                <button type="button" wire:click="setCategoryFilter('meeting-room')"
                    class="category-card text-left p-4 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/15 transition-all flex items-center space-x-3.5 group {{ $activeCategory === 'meeting-room' ? 'ring-2 ring-indigo-400 bg-white/20' : '' }}">
                    <div
                        class="w-12 h-12 rounded-xl bg-indigo-400/20 text-indigo-300 flex items-center justify-center text-xl shrink-0 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-users-rectangle"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-white">Meeting Room</h4>
                        <span class="text-xs text-slate-300">Rapat, Workshop &amp; Seminar</span>
                    </div>
                </button>

                <button type="button" wire:click="setCategoryFilter('guest-house')"
                    class="category-card text-left p-4 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/15 transition-all flex items-center space-x-3.5 group {{ $activeCategory === 'guest-house' ? 'ring-2 ring-pink-400 bg-white/20' : '' }}">
                    <div
                        class="w-12 h-12 rounded-xl bg-pink-400/20 text-pink-300 flex items-center justify-center text-xl shrink-0 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-bed"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-white">Guest House</h4>
                        <span class="text-xs text-slate-300">Penginapan &amp; Istirahat VIP</span>
                    </div>
                </button>

            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
        <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-card border border-slate-100">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-center">

                <div>
                    <label for="searchInput"
                        class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Cari Nama
                        Ruangan</label>
                    <div class="relative">
                        <input type="text" wire:model.live.debounce.300ms="search" id="searchInput"
                            placeholder="Contoh: Grand Ballroom..."
                            class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 focus:outline-none focus:border-mm-blue">
                        <i
                            class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label for="capacityFilter"
                        class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Kapasitas
                        Tamu</label>
                    <div class="relative">
                        <select id="capacityFilter" wire:model.live="capacityFilter"
                            class="w-full pl-3 pr-8 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 focus:outline-none focus:border-mm-blue appearance-none cursor-pointer">
                            <option value="all">Semua Kapasitas</option>
                            <option value="small">1 - 30 Orang</option>
                            <option value="medium">30 - 150 Orang</option>
                            <option value="large">150 - 1.000+ Orang</option>
                        </select>
                        <i
                            class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                    </div>
                </div>

                <div>
                    <label for="priceFilter"
                        class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Rentang
                        Harga</label>
                    <div class="relative">
                        <select id="priceFilter" wire:model.live="priceFilter"
                            class="w-full pl-3 pr-8 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 focus:outline-none focus:border-mm-blue appearance-none cursor-pointer">
                            <option value="all">Semua Harga</option>
                            <option value="under1m">&lt; Rp 1 Juta</option>
                            <option value="1m-5m">Rp 1 Juta - Rp 5 Juta</option>
                            <option value="above5m">&gt; Rp 5 Juta</option>
                        </select>
                        <i
                            class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                    </div>
                </div>

                <div>
                    <label for="sortFilter"
                        class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Urutkan
                        Berdasarkan</label>
                    <div class="relative">
                        <select id="sortFilter" wire:model.live="sortFilter"
                            class="w-full pl-3 pr-8 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 focus:outline-none focus:border-mm-blue appearance-none cursor-pointer">
                            <option value="popular">Paling Populer</option>
                            <option value="price-asc">Harga Terendah</option>
                            <option value="price-desc">Harga Tertinggi</option>
                            <option value="capacity-desc">Kapasitas Terbesar</option>
                        </select>
                        <i
                            class="fa-solid fa-arrow-down-wide-short absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center flex-wrap gap-2">
                <button type="button" wire:click="setCategoryFilter('all')"
                    class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ $activeCategory === 'all' ? 'bg-mm-navy text-white shadow-sm' : 'bg-white text-slate-600 hover:text-mm-blue border border-slate-200' }}">
                    Semua Kategori ({{ $categoryCounts['all'] }})
                </button>
                <button type="button" wire:click="setCategoryFilter('event-hall')"
                    class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ $activeCategory === 'event-hall' ? 'bg-mm-navy text-white shadow-sm' : 'bg-white text-slate-600 hover:text-mm-blue border border-slate-200' }}">
                    Function Hall ({{ $categoryCounts['event-hall'] }})
                </button>
                <button type="button" wire:click="setCategoryFilter('meeting-room')"
                    class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ $activeCategory === 'meeting-room' ? 'bg-mm-navy text-white shadow-sm' : 'bg-white text-slate-600 hover:text-mm-blue border border-slate-200' }}">
                    Meeting Room ({{ $categoryCounts['meeting-room'] }})
                </button>
                <button type="button" wire:click="setCategoryFilter('guest-house')"
                    class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ $activeCategory === 'guest-house' ? 'bg-mm-navy text-white shadow-sm' : 'bg-white text-slate-600 hover:text-mm-blue border border-slate-200' }}">
                    Guest House ({{ $categoryCounts['guest-house'] }})
                </button>
            </div>

            <div class="text-xs text-slate-500 flex items-center space-x-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                <span>Ketersediaan diperbarui dari sistem reservasi</span>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div id="roomsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($rooms as $room)
            <div wire:key="room-{{ $room->id }}"
                class="room-card bg-white rounded-3xl overflow-hidden shadow-card hover:shadow-xl transition-all duration-300 border border-slate-100 flex flex-col justify-between group">
                <div class="relative h-60 overflow-hidden">
                    <img src="{{ $room->thumbnailUrl() }}" alt="{{ $room->name }}"
                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">

                    <span
                        class="absolute top-4 left-4 bg-mm-navy/90 text-white text-[11px] font-bold px-3 py-1 rounded-full backdrop-blur-md">
                        <i
                            class="fa-solid fa-{{ $room->category->slug === 'guesthouse' ? 'bed' : ($room->category->slug === 'meeting' ? 'users-rectangle' : 'landmark') }} mr-1"></i>
                        {{ $room->category->name }}
                    </span>
                    <span
                        class="absolute top-4 right-4 bg-emerald-500/90 text-white text-[10px] font-bold px-2.5 py-1 rounded-full backdrop-blur-md flex items-center space-x-1">
                        <i class="fa-solid fa-circle-check text-[9px]"></i>
                        <span>Tersedia</span>
                    </span>
                    <div
                        class="absolute bottom-3 left-4 bg-black/60 backdrop-blur-md text-white text-xs px-3 py-1 rounded-xl flex items-center space-x-2">
                        <i
                            class="fa-solid fa-users text-xs {{ $room->category->slug === 'guesthouse' ? 'text-pink-300' : ($room->category->slug === 'meeting' ? 'text-indigo-300' : 'text-mm-cyan') }}"></i>
                        <span class="font-bold">
                            {{ $room->capacity_min ? $room->capacity_min . ' - ' . $room->capacity_max : $room->capacity_max }}
                            {{ $room->capacity_min ? 'Tamu' : 'Orang' }}
                        </span>
                    </div>
                </div>

                <div class="p-5 sm:p-6 flex-grow flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1.5 mb-2 text-xs">
                            @if ($room->published_reviews_count)
                            <i class="fa-solid fa-star text-amber-400"></i>
                            <span class="font-bold text-slate-700">{{ number_format($room->published_reviews_avg_rating, 1) }}</span>
                            <span class="text-slate-400">({{ $room->published_reviews_count }} ulasan)</span>
                            @else
                            <span class="text-slate-400">Belum ada ulasan</span>
                            @endif
                        </div>
                        <div class="mb-2">
                            <span
                                class="text-[11px] font-bold {{ $room->category->slug === 'guesthouse' ? 'text-pink-600' : ($room->category->slug === 'meeting' ? 'text-indigo-600' : 'text-mm-blue') }} uppercase tracking-wider">
                                SKEMA: {{ $room->category->scheme->label() }}
                            </span>
                        </div>

                        <h3 class="font-bold text-xl text-mm-navy mb-2 group-hover:text-mm-blue transition-colors">
                            {{ $room->name }}
                        </h3>
                        <p class="text-xs text-slate-500 leading-relaxed mb-4">
                            {{ $room->description ?: 'Ruangan ' . $room->name . ' dengan fasilitas lengkap untuk kebutuhan acara Anda.' }}
                        </p>

                        <div class="flex flex-wrap gap-1.5 mb-5">
                            @foreach ($room->facilities as $facility)
                            <span
                                class="text-[10px] font-semibold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg">
                                <i
                                    class="fa-solid fa-{{ $this->getFacilityIcon($facility->name) }} {{ $this->getFacilityColor($facility->name) }} mr-1"></i>{{ $facility->name }}
                            </span>
                            @endforeach
                            @if ($room->facilities->count() === 0)
                            <span
                                class="text-[10px] font-semibold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg">
                                <i class="fa-solid fa-check text-emerald-500 mr-1"></i>Fasilitas standar
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[11px] text-slate-400 block font-medium">Harga Sewa Mulai</span>
                            <span class="text-lg font-extrabold text-mm-navy">Rp
                                {{ number_format($room->base_price, 0, ',', '.') }}</span>
                            <span class="text-[11px] text-slate-400">
                                {{ $room->category->scheme->priceSuffix() }}
                            </span>
                        </div>
                        <a href="{{ route('room.detail', $room->id) }}" wire:navigate
                            class="bg-mm-navy hover:bg-mm-blue text-white font-bold text-xs px-4 py-2.5 rounded-xl transition-all shadow hover:shadow-md flex items-center space-x-1.5">
                            <span>Lihat Detail</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <i class="fa-solid fa-magnifying-glass text-4xl text-slate-300 mb-4"></i>
                <h3 class="text-lg font-bold text-slate-600 mb-2">Tidak ada ruangan ditemukan</h3>
                <p class="text-slate-500">Coba ubah filter atau kata kunci pencarian Anda.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $rooms->links() }}
        </div>
    </section>
</div>
