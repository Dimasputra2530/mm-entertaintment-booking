<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'MM Entertainment - Creating Unforgettable Moments' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        mm: {
                            navy: '#101c42',
                            blue: '#0072ce',
                            cyan: '#00a4e4',
                            dark: '#1e293b',
                            grey: '#64748b',
                            light: '#f8fafc',
                            card: '#f1f5f9'
                        }
                    },
                    boxShadow: {
                        'soft': '0 10px 30px -10px rgba(0, 114, 206, 0.15)',
                        'card': '0 4px 20px rgba(0, 0, 0, 0.05)'
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .hero-banner {
            border-radius: 2rem;
            position: relative;
            overflow: hidden;
        }

        * {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        *::-webkit-scrollbar {
            display: none;
        }
    </style>

    @livewireStyles
    @stack('styles')
</head>

<body class="antialiased min-h-screen flex flex-col justify-between selection:bg-mm-blue selection:text-white">

    <header class="fixed top-0 left-0 right-0 z-50 glass-nav border-b border-slate-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">

                <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                    <div
                        class="w-12 h-12 bg-white rounded-xl shadow-md p-1.5 border border-slate-100 flex items-center justify-center transition-transform group-hover:scale-105">
                        <img src="{{ asset('assets/logo.png') }}" alt="MM Entertainment Logo"
                            class="w-full h-full object-contain rounded-lg">
                    </div>
                    <div>
                        <span class="text-xl font-extrabold tracking-tight text-mm-navy block leading-none">MM</span>
                        <span
                            class="text-[10px] font-bold tracking-widest text-mm-grey uppercase block mt-0.5">ENTERTAINMENT</span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center space-x-8">
                    <a href="{{ route('home') }}#home"
                        class="text-sm font-semibold text-mm-navy hover:text-mm-blue transition-colors">Home</a>
                    <a href="{{ route('home') }}#tentang"
                        class="text-sm font-semibold text-slate-600 hover:text-mm-blue transition-colors">Tentang</a>
                    <a href="{{ route('home') }}#layanan"
                        class="text-sm font-semibold text-slate-600 hover:text-mm-blue transition-colors">Layanan</a>
                    <a href="{{ route('home') }}#galeri"
                        class="text-sm font-semibold text-slate-600 hover:text-mm-blue transition-colors">Galeri</a>
                    <a href="{{ route('home') }}#lokasi"
                        class="text-sm font-semibold text-slate-600 hover:text-mm-blue transition-colors">Lokasi</a>
                    <a href="{{ route('home') }}#kontak"
                        class="text-sm font-semibold text-slate-600 hover:text-mm-blue transition-colors">Kontak</a>
                </nav>

                <div class="hidden md:flex items-center space-x-3">
                    @auth
                    <div class="flex items-center space-x-3">
                        @if (Auth::user()->canAccessAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                            class="text-xs font-bold bg-slate-100 hover:bg-slate-200 text-mm-navy px-3.5 py-2 rounded-xl transition-all flex items-center space-x-1.5 border border-slate-200">
                            <i class="fa-solid fa-gauge text-mm-blue text-xs"></i>
                            <span>Panel Admin ({{ Str::words(Auth::user()->name, 1, '') }})</span>
                        </a>
                        @else
                        <a href="{{ route('customer.profile') }}"
                            class="text-xs font-bold bg-slate-100 hover:bg-slate-200 text-mm-navy px-3.5 py-2 rounded-xl transition-colors flex items-center space-x-1.5 border border-slate-200">
                            <i class="fa-regular fa-circle-user text-mm-blue text-sm"></i>
                            <span>Profil Saya</span>
                        </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                class="text-slate-400 hover:text-rose-600 p-2 text-xs transition-colors" title="Keluar">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            </button>
                        </form>
                    </div>
                    @else
                    <a href="{{ route('login') }}"
                        class="text-sm font-semibold text-slate-700 hover:text-mm-blue px-3 py-2 transition-colors flex items-center space-x-1.5">
                        <i class="fa-regular fa-user text-xs"></i>
                        <span>Login / Register</span>
                    </a>
                    @endauth

                    <a href="{{ route('booking.catalog') }}"
                        class="bg-mm-navy hover:bg-mm-blue text-white text-sm font-semibold px-5 py-2.5 rounded-full transition-all shadow-md hover:shadow-lg active:scale-95 flex items-center space-x-2">
                        <i class="fa-solid fa-calendar-check text-xs"></i>
                        <span>Booking Now</span>
                    </a>
                </div>

                <div class="md:hidden flex items-center space-x-2">
                    <button id="mobileMenuBtn" type="button"
                        class="p-2 rounded-lg text-slate-600 hover:text-mm-navy hover:bg-slate-100 focus:outline-none">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobileMenu" class="hidden md:hidden bg-white border-b border-slate-200 px-4 pt-2 pb-6 space-y-3">
            <a href="{{ route('home') }}#home" onclick="closeMobileMenu()"
                class="block py-2 text-sm font-semibold text-mm-navy hover:text-mm-blue">Home</a>
            <a href="{{ route('home') }}#tentang" onclick="closeMobileMenu()"
                class="block py-2 text-sm font-semibold text-slate-600 hover:text-mm-blue">Tentang</a>
            <a href="{{ route('home') }}#layanan" onclick="closeMobileMenu()"
                class="block py-2 text-sm font-semibold text-slate-600 hover:text-mm-blue">Layanan</a>
            <a href="{{ route('booking.catalog') }}" onclick="closeMobileMenu()"
                class="block py-2 text-sm font-semibold text-slate-600 hover:text-mm-blue">Katalog Ruangan</a>
            <a href="{{ route('home') }}#galeri" onclick="closeMobileMenu()"
                class="block py-2 text-sm font-semibold text-slate-600 hover:text-mm-blue">Galeri</a>
            <a href="{{ route('home') }}#kontak" onclick="closeMobileMenu()"
                class="block py-2 text-sm font-semibold text-slate-600 hover:text-mm-blue">Kontak</a>
            <div class="pt-3 border-t border-slate-100 flex flex-col space-y-2">
                @auth
                @if (Auth::user()->canAccessAdmin())
                <a href="{{ route('admin.dashboard') }}"
                    class="w-full text-center bg-slate-100 text-mm-navy font-bold py-2.5 rounded-xl text-xs">Panel
                    Admin</a>
                @else
                <a href="{{ route('customer.profile') }}" onclick="closeMobileMenu()"
                    class="w-full text-center bg-slate-100 hover:bg-slate-200 text-mm-navy font-bold py-2.5 rounded-xl text-xs">Profil
                    Saya</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit"
                        class="w-full text-center text-rose-600 font-bold py-2 rounded-xl text-xs">Logout
                        (Keluar)
                    </button>
                </form>
                @else
                <a href="{{ route('login') }}"
                    class="w-full text-center border border-slate-200 text-slate-700 font-bold py-2.5 rounded-xl text-xs">Login
                    / Register</a>
                @endauth
                <a href="{{ route('booking.catalog') }}"
                    class="w-full text-center bg-mm-navy text-white font-bold py-2.5 rounded-xl text-xs">Booking
                    Now</a>
            </div>
        </div>
    </header>

    <main class="flex-grow pt-20">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 pt-12 pb-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">

                <div class="space-y-4 md:col-span-1">
                    <div class="flex items-center space-x-3">
                        <div
                            class="w-10 h-10 bg-white rounded-xl shadow p-1 border border-slate-100 flex items-center justify-center">
                            <img src="{{ asset('assets/logo.png') }}" alt="MM Entertainment Logo"
                                class="w-full h-full object-contain rounded-lg">
                        </div>
                        <span class="text-lg font-extrabold text-mm-navy">MM Entertainment</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Penyedia solusi venue, function hall, meeting room, guest house, dan cafe and resto.
                    </p>
                    <div class="flex space-x-3 text-slate-400 pt-2">
                        <a href="https://wa.me/6285943578622" target="_blank"
                            class="w-8 h-8 rounded-full bg-slate-100 hover:bg-emerald-600 hover:text-white flex items-center justify-center text-xs transition-colors"
                            title="WhatsApp MMEntertainment">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                        <a href="tel:+6285943578622"
                            class="w-8 h-8 rounded-full bg-slate-100 hover:bg-mm-blue hover:text-white flex items-center justify-center text-xs transition-colors"
                            title="Telepon MMEntertainment">
                            <i class="fa-solid fa-phone"></i>
                        </a>
                        <a href="mailto:info@mmentertainment.id"
                            class="w-8 h-8 rounded-full bg-slate-100 hover:bg-mm-blue hover:text-white flex items-center justify-center text-xs transition-colors"
                            title="Email MMEntertainment">
                            <i class="fa-solid fa-envelope"></i>
                        </a>
                        <a href="https://www.instagram.com/mmeindramayu/" target="_blank"
                            class="w-8 h-8 rounded-full bg-slate-100 hover:bg-mm-blue hover:text-white flex items-center justify-center text-xs transition-colors"
                            title="Instagram MMEntertainment">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold text-sm text-mm-navy mb-4">Navigasi Utama</h4>
                    <ul class="space-y-2 text-xs font-medium text-slate-500">
                        <li><a href="{{ route('home') }}#home" class="hover:text-mm-blue transition-colors">Home</a>
                        </li>
                        <li><a href="{{ route('home') }}#tentang"
                                class="hover:text-mm-blue transition-colors">Tentang Kami</a></li>
                        <li><a href="{{ route('home') }}#layanan"
                                class="hover:text-mm-blue transition-colors">Layanan & Paket</a></li>
                        <li><a href="{{ route('booking.catalog') }}"
                                class="hover:text-mm-blue transition-colors">Katalog Ruangan</a></li>
                        <li><a href="{{ route('home') }}#galeri" class="hover:text-mm-blue transition-colors">Galeri
                                Dokumentasi</a></li>
                        <li><a href="{{ route('home') }}#kontak" class="hover:text-mm-blue transition-colors">Kontak
                                Kami</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-sm text-mm-navy mb-4">Kategori Venue</h4>
                    <ul class="space-y-2 text-xs font-medium text-slate-500">
                        <li><a href="{{ route('booking.catalog') }}?category=event-hall"
                                class="hover:text-mm-blue transition-colors">Function & Event Hall</a></li>
                        <li><a href="{{ route('booking.catalog') }}?category=meeting-room"
                                class="hover:text-mm-blue transition-colors">Meeting Room</a></li>
                        <li><a href="{{ route('booking.catalog') }}?category=guest-house"
                                class="hover:text-mm-blue transition-colors">Guest House</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-sm text-mm-navy mb-4">Pusat Informasi</h4>
                    <div class="space-y-2.5 text-xs text-slate-500 leading-relaxed">
                        <div class="flex items-start space-x-2.5">
                            <i class="fa-solid fa-location-dot text-mm-blue mt-0.5 text-xs"></i>
                            <span>Jl. Pasarean No.38-36, Karangmalang, Kec. Indramayu, Kabupaten Indramayu, Jawa Barat 45213</span>
                        </div>
                        <div class="flex items-center space-x-2.5">
                            <i class="fa-brands fa-whatsapp text-emerald-500 text-xs"></i>
                            <span class="font-semibold text-slate-700">+62 859-4357-8622</span>
                        </div>
                        <div class="flex items-center space-x-2.5">
                            <i class="fa-solid fa-envelope text-mm-blue text-xs"></i>
                            <span>info@mmentertainment.id</span>
                        </div>
                        <div class="flex items-center space-x-2.5">
                            <i class="fa-solid fa-clock text-slate-400 text-xs"></i>
                            <span>Buka Setiap Hari: 08.00 - 22.00 WIB</span>
                        </div>
                    </div>
                </div>

            </div>

            <div
                class="border-t border-slate-100 pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 space-y-2 sm:space-y-0">
                <p>&copy; 2026 MM Entertainment Indramayu. All rights reserved.</p>
                <div class="flex space-x-4">
                    <a href="javascript:void(0)" class="hover:text-slate-600 transition-colors">Kebijakan Privasi</a>
                    <a href="javascript:void(0)" class="hover:text-slate-600 transition-colors">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <div id="toast"
        class="fixed bottom-6 right-6 z-50 bg-mm-navy text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center space-x-3 hidden transform transition-all duration-300">
        <div id="toastIcon"
            class="w-8 h-8 rounded-full bg-green-500/20 text-green-400 flex items-center justify-center shrink-0">
            <i class="fa-solid fa-check"></i>
        </div>
        <span id="toastMsg" class="text-sm font-semibold">Berhasil!</span>
    </div>

    @livewireScripts
    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        function closeMobileMenu() {
            if (mobileMenu) mobileMenu.classList.add('hidden');
        }

        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMsg = document.getElementById('toastMsg');
            const toastIcon = document.getElementById('toastIcon');

            if (!toast) return;

            toastMsg.innerText = message;
            if (type === 'error') {
                toastIcon.className =
                    "w-8 h-8 rounded-full bg-rose-500/20 text-rose-400 flex items-center justify-center shrink-0";
                toastIcon.innerHTML = '<i class="fa-solid fa-xmark"></i>';
            } else {
                toastIcon.className =
                    "w-8 h-8 rounded-full bg-green-500/20 text-green-400 flex items-center justify-center shrink-0";
                toastIcon.innerHTML = '<i class="fa-solid fa-check"></i>';
            }

            toast.classList.remove('hidden');
            setTimeout(() => {
                toast.classList.add('hidden');
            }, 3500);
        }

        window.addEventListener('notify', (event) => {
            const {
                type = 'success', message
            } = event.detail || {};

            if (message) showToast(message, type);
        });

        @if(session('success'))
        document.addEventListener('DOMContentLoaded', () => showToast("{{ session('success') }}", 'success'));
        @endif
        @if(session('error'))
        document.addEventListener('DOMContentLoaded', () => showToast("{{ session('error') }}", 'error'));
        @endif
        @if(session('info'))
        document.addEventListener('DOMContentLoaded', () => showToast("{{ session('info') }}", 'info'));
        @endif
    </script>
    @stack('scripts')
</body>

</html>
