@extends('layouts.app')

@section('content')
@php
$aboutContent = $siteContent->get('tentang');
$aboutData = $aboutContent?->data ?? [];
$serviceContent = $siteContent->get('layanan');
$serviceData = $serviceContent?->data ?? [];
$galleryContent = $siteContent->get('galeri');
$contactContent = $siteContent->get('kontak');
$contactData = $contactContent?->data ?? [];
$reviews = \Illuminate\Support\Facades\DB::table('reviews')
->leftJoin('customers', 'customers.id', '=', 'reviews.customer_id')
->leftJoin('bookings', 'bookings.id', '=', 'reviews.booking_id')
->leftJoin('rooms', 'rooms.id', '=', 'bookings.room_id')
->select('reviews.*', 'customers.name as related_customer_name', 'rooms.name as related_room_name')
->limit(3)
->get();
@endphp

<section id="home" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-12">
    <div class="hero-banner relative min-h-[520px] bg-cover bg-center flex flex-col justify-between p-6 sm:p-10 md:p-14 text-white shadow-2xl" style="background-image: linear-gradient(rgba(16, 28, 66, 0.4), rgba(16, 28, 66, 0.7)), url('{{ asset($aboutData['image'] ?? '') }}');">

        <div class="flex justify-end">
            <div class="glass-nav text-slate-800 px-4 py-2 rounded-full flex items-center space-x-3 shadow-lg border border-white/20">
                <div class="flex -space-x-2 overflow-hidden">
                    <img class="inline-block h-7 w-7 rounded-full ring-2 ring-white" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80" alt="Client">
                    <img class="inline-block h-7 w-7 rounded-full ring-2 ring-white" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80" alt="Client">
                    <img class="inline-block h-7 w-7 rounded-full ring-2 ring-white" src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=100&q=80" alt="Client">
                </div>
                <span class="text-xs font-bold text-mm-navy">{{ $aboutData['hero_badge'] ?? '' }}</span>
            </div>
        </div>

        <div class="max-w-xl my-8 sm:my-12">
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight text-white mb-4">
                {{ $aboutData['hero_title'] ?? '' }}
            </h1>
            <p class="text-slate-200 text-sm sm:text-base font-normal leading-relaxed">
                {{ $aboutData['hero_description'] ?? '' }}
            </p>
        </div>

        <div class="bg-white rounded-2xl md:rounded-full p-3 sm:p-4 shadow-2xl text-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4 px-6 md:px-8">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 rounded-full bg-blue-50 text-mm-blue flex items-center justify-center text-xl shrink-0 shadow-sm">
                    <i class="fa-solid fa-hotel"></i>
                </div>
                <div>
                    <span class="text-base sm:text-lg font-extrabold text-mm-navy leading-tight block">
                        {{ $aboutData['catalog_title'] ?? '' }}
                    </span>
                    <span class="text-xs text-slate-500 hidden sm:block">
                        {{ $aboutData['catalog_description'] ?? '' }}
                    </span>
                </div>
            </div>
            <div>
                <a href="{{ route('booking.catalog') }}" class="w-full sm:w-auto bg-mm-navy hover:bg-mm-blue text-white rounded-xl md:rounded-full py-3.5 px-8 font-bold text-sm flex items-center justify-center space-x-2 transition-all shadow-md hover:shadow-lg active:scale-95 shrink-0">
                    <i class="fa-solid fa-calendar-check text-xs"></i>
                    <span>Lihat Katalog</span>
                </a>
            </div>
        </div>

    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($aboutData['features'] ?? [] as $feature)
        <div class="bg-indigo-50/60 rounded-2xl p-4 flex items-center space-x-4 border border-indigo-100/50">
            <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-mm-blue shadow-sm shrink-0">
                <i class="fa-solid {{ $feature['icon'] ?? '' }} text-xl"></i>
            </div>
            <div>
                <h4 class="font-bold text-sm text-mm-navy">{{ $feature['title'] ?? '' }}</h4>
                <p class="text-xs text-slate-500 mt-0.5">{{ $feature['description'] ?? '' }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>

<section id="tentang" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

        <div class="lg:col-span-5 space-y-5 md:space-y-6 order-2 lg:order-1">
            <div>
                <span class="text-xs font-bold text-mm-blue uppercase tracking-widest block mb-2">Mengapa Memilih Kami</span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-mm-navy leading-tight">
                    {{ $aboutContent?->title ?? '' }}
                </h2>
            </div>

            <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                {{ $aboutContent?->description ?? '' }}
            </p>

            <div class="space-y-3 sm:space-y-3.5 pt-2">
                @foreach ($aboutData['highlights'] ?? [] as $highlight)
                <div class="flex items-start space-x-3">
                    <div class="w-6 h-6 rounded-full bg-blue-100 text-mm-blue flex items-center justify-center shrink-0 mt-0.5">
                        <i class="fa-solid fa-check text-xs"></i>
                    </div>
                    <span class="text-xs sm:text-sm font-medium text-slate-700">{{ $highlight }}</span>
                </div>
                @endforeach
            </div>

            <div class="pt-4">
                <a href="{{ route('booking.catalog') }}" class="inline-flex items-center space-x-2 bg-mm-navy hover:bg-mm-blue text-white font-semibold text-xs sm:text-sm px-6 py-3 rounded-xl transition-colors shadow">
                    <span>Booking sekarang</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>

        <div class="lg:col-span-7 order-1 lg:order-2">
            <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white">
                <img src="{{ $aboutContent?->image_path ? $aboutContent->imageUrl() : asset($aboutData['image'] ?? '') }}" alt="Showcase Indoor Event" class="w-full h-[280px] sm:h-[380px] md:h-[450px] object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                <div class="absolute bottom-4 left-4 right-4 sm:bottom-6 sm:left-6 text-white">
                    <span class="bg-white/20 backdrop-blur-md text-white text-[10px] sm:text-xs font-bold px-3 py-1 rounded-full mb-2 inline-block">MM Entertainment</span>
                    <h3 class="text-base sm:text-xl font-bold">{{ $aboutData['address_overlay'] ?? '' }}</h3>
                </div>
            </div>
        </div>

    </div>
</section>

<section id="layanan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 space-y-4 sm:space-y-0">
        <div>
            <span class="text-xs font-bold text-mm-blue uppercase tracking-widest block mb-1">LAYANAN UTAMA KAMI</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-mm-navy">{{ $serviceContent?->title ?? '' }}</h2>
            <p class="text-slate-500 text-xs sm:text-sm mt-1">{{ $serviceContent?->description ?? '' }}</p>
        </div>
        <a href="#kontak" class="text-xs sm:text-sm font-bold text-mm-blue hover:text-mm-navy flex items-center space-x-2 transition-colors">
            <span>{{ $serviceData['consultation_label'] ?? '' }}</span>
            <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($serviceData['cards'] ?? [] as $card)
        <div class="bg-white rounded-3xl overflow-hidden shadow-card hover:shadow-xl transition-all duration-300 border border-slate-100 flex flex-col justify-between group">
            <div class="relative h-52 sm:h-60 overflow-hidden">
                <img src="{{ asset($card['image'] ?? '') }}" alt="{{ $card['title'] ?? '' }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                <span class="absolute top-4 left-4 bg-indigo-600/90 text-white text-[11px] font-bold px-3 py-1 rounded-full backdrop-blur-md">{{ $card['category'] ?? '' }}</span>
            </div>
            <div class="p-5 sm:p-6 flex-grow flex flex-col justify-between">
                <div>
                    <div class="flex items-center space-x-2 text-xs font-bold text-mm-blue mb-2">
                        <i class="fa-solid {{ $card['icon'] ?? '' }}"></i>
                        <span>{{ $card['eyebrow'] ?? '' }}</span>
                    </div>
                    <h3 class="font-bold text-lg sm:text-xl text-mm-navy mb-2 group-hover:text-mm-blue transition-colors">{{ $card['title'] ?? '' }}</h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">{{ $card['description'] ?? '' }}</p>
                    <ul class="text-xs text-slate-600 space-y-2 mb-6">
                        @foreach ($card['items'] ?? [] as $item)
                        <li class="flex items-center space-x-2">
                            <i class="fa-solid fa-circle-check text-mm-cyan text-[10px]"></i>
                            <span>{{ $item }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <span class="text-[11px] text-slate-400 block">Mulai dari</span>
                        <span class="text-base sm:text-lg font-extrabold text-mm-navy">Rp {{ number_format($minPrices[$card['category_slug']] ?? 0, 0, ',', '.') }}</span>
                        <span class="text-[11px] text-slate-400">{{ $card['period'] ?? '' }}</span>
                    </div>
                    <a href="{{ route('booking.catalog') }}?category={{ $card['category_slug'] ?? '' }}" class="bg-slate-100 hover:bg-mm-navy hover:text-white text-mm-navy font-bold text-xs px-3.5 sm:px-4 py-2.5 rounded-xl transition-colors">Booking Now</a>
                </div>
            </div>
        </div>
        @endforeach

        @if (false)

        <div class="bg-white rounded-3xl overflow-hidden shadow-card hover:shadow-xl transition-all duration-300 border border-slate-100 flex flex-col justify-between group">
            <div class="relative h-52 sm:h-60 overflow-hidden">
                <img src="/assets/kategori/hall.png" alt="Function & Event Hall" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                <span class="absolute top-4 left-4 bg-indigo-600/90 text-white text-[11px] font-bold px-3 py-1 rounded-full backdrop-blur-md">Kategori 01</span>
            </div>
            <div class="p-5 sm:p-6 flex-grow flex flex-col justify-between">
                <div>
                    <div class="flex items-center space-x-2 text-xs font-bold text-mm-blue mb-2">
                        <i class="fa-solid fa-building-columns"></i>
                        <span>PER ACARA / SESI WAKTU</span>
                    </div>
                    <h3 class="font-bold text-lg sm:text-xl text-mm-navy mb-2 group-hover:text-mm-blue transition-colors">Grand Event & Function Hall</h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">
                        Gedung megah berkapasitas hingga 500 orang, ber-AC sentral, dilengkapi sound system, tata lampu, dan stage rigging untuk resepsi pernikahan, wisuda, atau seminar.
                    </p>
                    <ul class="text-xs text-slate-600 space-y-2 mb-6">
                        <li class="flex items-center space-x-2">
                            <i class="fa-solid fa-circle-check text-mm-cyan text-[10px]"></i>
                            <span>Kapasitas 100 - 500 Tamu Undangan</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i class="fa-solid fa-circle-check text-mm-cyan text-[10px]"></i>
                            <span>Sesi Pagi, Siang, Malam, atau Full Day</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i class="fa-solid fa-circle-check text-mm-cyan text-[10px]"></i>
                            <span>AC Sentral, Panggung & Sound Lengkap</span>
                        </li>
                    </ul>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <span class="text-[11px] text-slate-400 block">Mulai dari</span>
                        <span class="text-base sm:text-lg font-extrabold text-mm-navy">Rp {{ number_format($minPrices['event-hall'], 0, ',', '.') }}</span>
                        <span class="text-[11px] text-slate-400">/ sesi</span>
                    </div>
                    <a href="{{ route('booking.catalog') }}?category=event-hall" class="bg-slate-100 hover:bg-mm-navy hover:text-white text-mm-navy font-bold text-xs px-3.5 sm:px-4 py-2.5 rounded-xl transition-colors">
                        Booking Now
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl overflow-hidden shadow-card hover:shadow-xl transition-all duration-300 border border-slate-100 flex flex-col justify-between group">
            <div class="relative h-52 sm:h-60 overflow-hidden">
                <img src="/assets/kategori/meetingroom.png" alt="Executive Meeting Room" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                <span class="absolute top-4 left-4 bg-purple-600/90 text-white text-[11px] font-bold px-3 py-1 rounded-full backdrop-blur-md">Kategori 02</span>
            </div>
            <div class="p-5 sm:p-6 flex-grow flex flex-col justify-between">
                <div>
                    <div class="flex items-center space-x-2 text-xs font-bold text-purple-600 mb-2">
                        <i class="fa-solid fa-users text-xs"></i>
                        <span>PER JAM / BLOK WAKTU</span>
                    </div>
                    <h3 class="font-bold text-lg sm:text-xl text-mm-navy mb-2 group-hover:text-mm-blue transition-colors">Meeting Room</h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">
                        Ruang pertemuan privat dan representatif dengan proyektor, whiteboard, high-speed Wi-Fi, dan tata meja fleksibel untuk rapat bisnis, presentasi, atau pelatihan.
                    </p>
                    <ul class="text-xs text-slate-600 space-y-2 mb-6">
                        <li class="flex items-center space-x-2">
                            <i class="fa-solid fa-circle-check text-purple-500 text-[10px]"></i>
                            <span>Kapasitas 10 - 50 Peserta Rapat</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i class="fa-solid fa-circle-check text-purple-500 text-[10px]"></i>
                            <span>Sewa Per Jam, Half Day (4 Jam), Full Day (8 Jam)</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i class="fa-solid fa-circle-check text-purple-500 text-[10px]"></i>
                            <span>Proyektor HD, Flipchart & Coffee Break Option</span>
                        </li>
                    </ul>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <span class="text-[11px] text-slate-400 block">Mulai dari</span>
                        <span class="text-base sm:text-lg font-extrabold text-mm-navy">Rp {{ number_format($minPrices['meeting-room'], 0, ',', '.') }}</span>
                        <span class="text-[11px] text-slate-400">/ jam</span>
                    </div>
                    <a href="{{ route('booking.catalog') }}?category=meeting-room" class="bg-slate-100 hover:bg-mm-navy hover:text-white text-mm-navy font-bold text-xs px-3.5 sm:px-4 py-2.5 rounded-xl transition-colors">
                        Booking Now
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl overflow-hidden shadow-card hover:shadow-xl transition-all duration-300 border border-slate-100 flex flex-col justify-between group md:col-span-2 lg:col-span-1">
            <div class="relative h-52 sm:h-60 overflow-hidden">
                <img src="/assets/kategori/guesthouse.png" alt="Deluxe Guest House" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                <span class="absolute top-4 left-4 bg-pink-600/90 text-white text-[11px] font-bold px-3 py-1 rounded-full backdrop-blur-md">Kategori 03</span>
            </div>
            <div class="p-5 sm:p-6 flex-grow flex flex-col justify-between">
                <div>
                    <div class="flex items-center space-x-2 text-xs font-bold text-pink-600 mb-2">
                        <i class="fa-solid fa-bed"></i>
                        <span>PER MALAM (CHECK-IN 14.00)</span>
                    </div>
                    <h3 class="font-bold text-lg sm:text-xl text-mm-navy mb-2 group-hover:text-mm-blue transition-colors">Guest House</h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">
                        Kamar penginapan nyaman berdesain modern minimalis, kasur spring bed premium, smart TV, kamar mandi dalam air panas, cocok untuk keluarga atau rombongan acara.
                    </p>
                    <ul class="text-xs text-slate-600 space-y-2 mb-6">
                        <li class="flex items-center space-x-2">
                            <i class="fa-solid fa-circle-check text-pink-500 text-[10px]"></i>
                            <span>Tipe Deluxe & Family Suite</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i class="fa-solid fa-circle-check text-pink-500 text-[10px]"></i>
                            <span>Check-in 14:00, Check-out 12:00</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i class="fa-solid fa-circle-check text-pink-500 text-[10px]"></i>
                            <span>Water Heater, Smart TV & Free Wi-Fi</span>
                        </li>
                    </ul>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <span class="text-[11px] text-slate-400 block">Mulai dari</span>
                        <span class="text-base sm:text-lg font-extrabold text-mm-navy">Rp {{ number_format($minPrices['guest-house'], 0, ',', '.') }}</span>
                        <span class="text-[11px] text-slate-400">/ malam</span>
                    </div>
                    <a href="{{ route('booking.catalog') }}?category=guest-house" class="bg-slate-100 hover:bg-mm-navy hover:text-white text-mm-navy font-bold text-xs px-3.5 sm:px-4 py-2.5 rounded-xl transition-colors">
                        Booking Now
                    </a>
                </div>
            </div>
        </div>

    </div>
    @endif
    </div>
</section>

<section id="galeri" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-16 bg-slate-100/60 rounded-3xl my-8 md:my-12">
    <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-12">
        <span class="text-xs font-bold text-mm-blue uppercase tracking-widest block mb-2">PORTFOLIO DOKUMENTASI</span>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-mm-navy">{{ $galleryContent?->title ?? '' }}</h2>
        <p class="text-slate-500 text-xs sm:text-sm mt-2">{{ $galleryContent?->description ?? '' }}</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($siteGalleries as $gallery)
        <div class="overflow-hidden rounded-2xl h-48 sm:h-56 md:h-64 group relative shadow-sm">
            <img src="{{ $gallery->imageUrl() }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="{{ $gallery->caption ?? '' }}">
        </div>
        @endforeach
    </div>
</section>

<section id="reviews" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-20">
    <div class="mb-10 sm:mb-12 text-center">
        <p class="text-xs uppercase text-mm-blue tracking-widest mb-2 font-bold">Ulasan Pilihan</p>
        <h2 class="text-2xl sm:text-4xl font-extrabold text-mm-navy tracking-tight">Apa Kata Pelanggan Kami?</h2>
    </div>

    @if ($reviews->contains('is_published', 1))
    <div class="flex flex-col md:flex-row items-center justify-center gap-5 md:gap-0 py-4 sm:py-10">
        @foreach ($reviews->where('is_published', 1)->values() as $index => $review)
        @php
        $reviewName = data_get($review, 'related_customer_name') ?? data_get($review, 'customer_name') ?? data_get($review, 'name') ?? 'Pelanggan';
        $reviewText = data_get($review, 'review') ?? data_get($review, 'comment') ?? data_get($review, 'message') ?? data_get($review, 'description') ?? '';
        $reviewRole = data_get($review, 'company') ?? data_get($review, 'position') ?? data_get($review, 'event_name') ?? '';
        $reviewRoomName = data_get($review, 'related_room_name');
        $reviewImage = data_get($review, 'image') ?? data_get($review, 'photo');
        $reviewRating = max(0, min(5, (float) (data_get($review, 'rating') ?? 5)));
        $rotations = ['md:-rotate-6', 'md:-rotate-2', 'md:rotate-3'];
        @endphp
        <article class="relative w-full max-w-sm md:w-[340px] md:h-[340px] md:-mx-8 rounded-2xl border border-slate-200 bg-white/90 shadow-xl backdrop-blur overflow-hidden {{ $rotations[$index] ?? '' }} {{ $index === 1 ? 'md:z-10' : '' }}">
            <div class="h-full p-5 sm:p-6 flex flex-col">
                <div class="inline-flex items-center justify-center h-8 w-8 rounded-lg bg-indigo-50 text-mm-blue mb-4">
                    <i class="fa-solid fa-quote-left text-sm"></i>
                </div>
                <p class="text-sm leading-relaxed text-slate-700 mb-5 flex-1">{{ $reviewText }}</p>
                <div class="pt-3 border-t border-slate-200 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2 min-w-0">
                        @if ($reviewImage)
                        <img src="{{ asset($reviewImage) }}" alt="Foto {{ $reviewName }}" class="h-9 w-9 rounded-full object-cover shrink-0">
                        @else
                        <div class="h-9 w-9 rounded-full bg-indigo-50 text-mm-blue flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-user text-sm"></i>
                        </div>
                        @endif
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-mm-navy truncate">{{ $reviewName }}</div>
                            @if ($reviewRole)
                            <div class="text-xs text-slate-500 truncate">{{ $reviewRole }}</div>
                            @endif
                            @if ($reviewRoomName)
                            <div class="text-xs text-slate-500 truncate">{{ $reviewRoomName }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-1 shrink-0" aria-label="Rating {{ $reviewRating }} dari 5">
                        <i class="fa-solid fa-star text-amber-400 text-xs"></i>
                        <span class="text-xs font-semibold text-slate-700">{{ number_format($reviewRating, 1) }}</span>
                    </div>
                </div>
            </div>
        </article>
        @endforeach
    </div>
    @else
    <p class="text-center text-sm text-slate-500">Belum ada ulasan pelanggan.</p>
    @endif
</section>

<section id="lokasi" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
    <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10">
        <span class="text-xs font-bold text-mm-blue uppercase tracking-widest block mb-2">KUNJUNGI KAMI</span>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-mm-navy">Lokasi MMEntertainment</h2>
        <p class="text-slate-500 text-xs sm:text-sm mt-2">Temukan lokasi kami dan rencanakan kunjungan Anda.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 lg:gap-6 rounded-3xl border border-slate-200 bg-white p-3 sm:p-4 shadow-lg">
        <div class="lg:col-span-2 min-h-[280px] sm:min-h-[360px] overflow-hidden rounded-2xl bg-slate-100">
            <iframe
                src="https://maps.google.com/maps?q=-6.340395,108.3257424&z=17&output=embed"
                title="Peta lokasi MMEntertainment"
                class="h-full min-h-[280px] sm:min-h-[360px] w-full border-0"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen>
            </iframe>
        </div>
        <div class="flex flex-col justify-center p-4 sm:p-6">
            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-mm-blue">
                <i class="fa-solid fa-location-dot text-lg" aria-hidden="true"></i>
            </div>
            <h3 class="text-lg font-bold text-mm-navy">MMEntertainment</h3>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">Jl. Pasarean No.38-36, Karangmalang, Kec. Indramayu, Kabupaten Indramayu, Jawa Barat 45213</p>
            <a href="https://www.google.com/maps/place/MMEntertainment/@-6.340395,108.3231675,17z/data=!3m1!4b1!4m6!3m5!1s0x2e6eb902c783268f:0x7c0bee48d3059af9!8m2!3d-6.340395!4d108.3257424!16s%2Fg%2F11tsm_gvpp?entry=ttu&g_ep=EgoyMDI2MTExMC4wIKXMDSoASAFQAw%3D%3D" target="_blank" rel="noopener noreferrer" class="mt-6 inline-flex w-fit items-center gap-2 rounded-xl bg-mm-navy px-4 py-3 text-sm font-semibold text-white transition hover:bg-mm-blue focus:outline-none focus:ring-2 focus:ring-mm-blue focus:ring-offset-2">
                Buka Petunjuk Arah <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>

<section id="kontak" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
    <div class="bg-mm-navy rounded-3xl p-6 sm:p-10 md:p-12 text-white shadow-2xl relative overflow-hidden">

        <div class="absolute -top-24 -right-24 w-72 sm:w-96 h-72 sm:h-96 bg-mm-blue/30 rounded-full blur-3xl pointer-events-none"></div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center relative z-10">
            <div>
                <span class="text-xs font-bold text-mm-cyan uppercase tracking-widest block mb-2">HUBUNGI KAMI</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold mb-3 sm:mb-4">{{ $contactContent?->title ?? '' }}</h2>
                <p class="text-slate-300 text-xs sm:text-sm leading-relaxed mb-6">{{ $contactContent?->description ?? '' }}</p>

                <div class="space-y-3.5 sm:space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 bg-white/10 rounded-xl flex items-center justify-center text-mm-cyan shrink-0">
                            <i class="fa-solid fa-phone text-xs sm:text-sm"></i>
                        </div>
                        <span class="text-xs sm:text-sm font-semibold break-all">{{ $contactData['phone'] ?? '' }}</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 bg-white/10 rounded-xl flex items-center justify-center text-mm-cyan shrink-0">
                            <i class="fa-solid fa-envelope text-xs sm:text-sm"></i>
                        </div>
                        <span class="text-xs sm:text-sm font-semibold break-all">{{ $contactData['email'] ?? '' }}</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 bg-white/10 rounded-xl flex items-center justify-center text-mm-cyan shrink-0">
                            <i class="fa-solid fa-location-dot text-xs sm:text-sm"></i>
                        </div>
                        <span class="text-xs sm:text-sm font-semibold">{{ $contactData['address'] ?? '' }}</span>
                    </div>
                </div>
            </div>

            <form onsubmit="handleContactSubmit(event)" class="bg-white rounded-2xl p-5 sm:p-6 text-slate-800 shadow-lg mt-2 lg:mt-0">
                <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
                    <h3 class="font-bold text-base sm:text-lg text-mm-navy">Konsultasi Acara</h3>
                    <span class="text-[10px] sm:text-[11px] font-bold bg-green-50 text-green-700 px-2.5 py-1 rounded-md">WhatsApp</span>
                </div>
                <div class="space-y-3">
                    <div>
                        <label for="contactName" class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
                        <input type="text" id="contactName" name="name" required autocomplete="name" placeholder="Masukkan nama Anda" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:border-mm-blue">
                    </div>
                    <div>
                        <label for="contactCategory" class="block text-xs font-semibold text-slate-600 mb-1">Pilih Kategori Kebutuhan</label>
                        <select id="contactCategory" name="category" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:border-mm-blue bg-white">
                            <option value="" disabled selected>Pilih kategori kebutuhan</option>
                            <option value="Function &amp; Event Hall">Function &amp; Event Hall</option>
                            <option value="Meeting Room">Meeting Room</option>
                            <option value="Guest House">Guest House</option>
                            <option value="Cafe and Resto">Cafe and Resto</option>
                        </select>
                    </div>
                    <div>
                        <label for="contactDetails" class="block text-xs font-semibold text-slate-600 mb-1">Detail Acara &amp; Catatan</label>
                        <textarea id="contactDetails" name="details" rows="3" required placeholder="Tuliskan perkiraan tanggal acara dan kebutuhan Anda..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:border-mm-blue"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-mm-blue hover:bg-mm-navy text-white font-bold text-xs sm:text-sm py-3 rounded-xl transition-colors shadow">
                        <i class="fa-brands fa-whatsapp mr-1"></i> Kirim Pesan via WhatsApp
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function handleContactSubmit(e) {
        e.preventDefault();
        const name = document.getElementById('contactName').value.trim();
        const category = document.getElementById('contactCategory').value;
        const details = document.getElementById('contactDetails').value.trim();
        const message = `Halo MM Entertainment, saya ingin konsultasi.\n\nNama: ${name}\nKategori kebutuhan: ${category}\nDetail acara: ${details}`;

        window.location.href = `https://wa.me/6285943578622?text=${encodeURIComponent(message)}`;
    }
</script>
@endpush
