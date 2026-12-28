@php
    $currentUser = auth()->user();
    $isSuperAdmin = $currentUser?->role === \App\Enums\UserRole::SUPER_ADMIN;
    $isAdmin = $currentUser?->role === \App\Enums\UserRole::ADMIN;
    $isAdminOrSuperAdmin = $isSuperAdmin || $isAdmin;
    $roleDescription = $isSuperAdmin
        ? 'Akses penuh sistem & operasional'
        : ($isAdmin ? 'Pengelolaan operasional' : 'Monitoring & akses baca');

    $adminRouteHeaders = [
        'admin.dashboard' => ['title' => 'Dashboard Ringkasan', 'breadcrumb' => 'Overview'],
        'admin.bookings*' => ['title' => 'Data Reservasi', 'breadcrumb' => 'Data Reservasi'],
        'admin.schedule*' => ['title' => 'Jadwal & Blokir Slot', 'breadcrumb' => 'Jadwal & Blokir Slot'],
        'admin.rooms*' => ['title' => 'Kelola Ruangan', 'breadcrumb' => 'Kelola Ruangan'],
        'admin.customers*' => ['title' => 'Data Pelanggan', 'breadcrumb' => 'Data Pelanggan'],
        'admin.packages*' => ['title' => 'Harga & Paket', 'breadcrumb' => 'Harga & Paket'],
        'admin.reports*' => ['title' => 'Rekap & Laporan', 'breadcrumb' => 'Rekap & Laporan'],
        'admin.reviews*' => ['title' => 'Ulasan Pelanggan', 'breadcrumb' => 'Ulasan Pelanggan'],
        'admin.settings*' => ['title' => 'Pengaturan Sistem', 'breadcrumb' => 'Pengaturan Sistem'],
        'admin.content*' => ['title' => 'Manajemen Konten', 'breadcrumb' => 'Manajemen Konten'],
    ];

    $matchedHeader = collect($adminRouteHeaders)->first(fn ($meta, $pattern) => request()->routeIs($pattern));
    $resolvedHeaderTitle = $headerTitle ?? ($matchedHeader['title'] ?? 'Dashboard Ringkasan');
    $resolvedHeaderBreadcrumb = $headerBreadcrumb ?? ($matchedHeader['breadcrumb'] ?? 'Overview');
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? $resolvedHeaderTitle }} - MM Entertainment</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }

        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #0072ce;
        }

        .sidebar-item.active {
            background-color: #0072ce;
            color: #ffffff;
            box-shadow: 0 4px 14px 0 rgba(0, 114, 206, 0.35);
        }

        .sidebar-item.active i {
            color: #ffffff !important;
        }
    </style>
    @livewireStyles
    @stack('styles')
</head>

<body class="antialiased min-h-screen bg-slate-50 flex selection:bg-mm-blue selection:text-white overflow-x-hidden">

    <div id="sidebarBackdrop" onclick="toggleSidebar(false)"
        class="fixed inset-0 z-30 bg-slate-900/50 backdrop-blur-sm hidden lg:hidden transition-opacity"
        aria-hidden="true"></div>

    <aside id="sidebar"
        class="fixed top-0 bottom-0 left-0 z-40 w-64 h-dvh bg-mm-navy text-white flex flex-col overflow-hidden transition-transform duration-300 lg:translate-x-0 -translate-x-full border-r border-slate-800 shadow-xl">
        <div class="flex flex-col flex-1 min-h-0">

            <div class="h-16 sm:h-20 px-5 sm:px-6 flex items-center justify-between border-b border-white/10 shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 group min-w-0">
                    <div
                        class="w-10 h-10 bg-white rounded-xl shadow p-1 border border-white/20 flex items-center justify-center shrink-0 transition-transform group-hover:scale-105">
                        <img src="{{ asset('assets/logo.png') }}" alt="MM Logo"
                            class="w-full h-full object-contain rounded-lg">
                    </div>
                    <div class="min-w-0">
                        <span class="text-base font-extrabold tracking-tight text-white block leading-none">MM
                            ADMIN</span>
                        <span class="text-[9px] font-bold tracking-widest text-mm-cyan uppercase block mt-0.5 truncate">PANEL
                            PENGELOLA</span>
                    </div>
                </a>
                <button type="button" onclick="toggleSidebar(false)" aria-label="Tutup menu"
                    class="lg:hidden p-2 -mr-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div class="px-5 sm:px-6 py-3 bg-white/5 border-b border-white/5 text-xs shrink-0">
                <span class="text-slate-300 text-[11px] font-medium block">
                    <strong class="text-white">{{ $currentUser?->role->label() ?? 'Admin' }}</strong>
                </span>
                <span class="text-slate-400 text-[10px]">{{ $roleDescription }}</span>
            </div>

            <nav class="flex-1 min-h-0 p-4 space-y-1 text-xs font-semibold overflow-y-auto">

                <div class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    {{ $isAdminOrSuperAdmin ? 'Menu Operasional' : 'Menu Monitoring' }}
                </div>

                <a href="{{ route('admin.dashboard') }}"
                    class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition-all text-left">
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-chart-pie w-4 text-center text-slate-400"></i>
                        <span>Dashboard</span>
                    </div>
                </a>

                <a href="{{ route('admin.bookings') }}"
                    class="sidebar-item {{ request()->routeIs('admin.bookings*') ? 'active' : '' }} w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition-all text-left">
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-calendar-check w-4 text-center text-slate-400"></i>
                        <span>Data Reservasi</span>
                    </div>
                </a>

                <a href="{{ route('admin.schedule') }}"
                    class="sidebar-item {{ request()->routeIs('admin.schedule*') ? 'active' : '' }} w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition-all text-left">
                    <div class="flex items-center space-x-3">
                        <i class="fa-regular fa-calendar-days w-4 text-center text-slate-400"></i>
                        <span>Jadwal & Blokir Slot</span>
                    </div>
                </a>

                <a href="{{ route('admin.rooms') }}"
                    class="sidebar-item {{ request()->routeIs('admin.rooms*') ? 'active' : '' }} w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition-all text-left">
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-hotel w-4 text-center text-slate-400"></i>
                        <span>Kelola Ruangan</span>
                    </div>
                </a>

                @if($isAdminOrSuperAdmin)
                    <a href="{{ route('admin.customers') }}"
                        class="sidebar-item {{ request()->routeIs('admin.customers*') ? 'active' : '' }} w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition-all text-left">
                        <div class="flex items-center space-x-3">
                            <i class="fa-solid fa-users w-4 text-center text-slate-400"></i>
                            <span>Data Pelanggan</span>
                        </div>
                    </a>
                @endif

                <div class="px-3 pt-4 pb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    {{ $isSuperAdmin ? 'Laporan & Pengaturan' : ($isAdmin ? 'Laporan & Konten' : 'Laporan') }}
                </div>

                <a href="{{ route('admin.packages') }}"
                    class="sidebar-item {{ request()->routeIs('admin.packages*') ? 'active' : '' }} w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition-all text-left">
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-boxes-stacked w-4 text-center text-slate-400"></i>
                        <span>Harga & Paket</span>
                    </div>
                </a>

                <a href="{{ route('admin.reports') }}"
                    class="sidebar-item {{ request()->routeIs('admin.reports*') ? 'active' : '' }} w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition-all text-left">
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-file-invoice-dollar w-4 text-center text-slate-400"></i>
                        <span>Rekap & Laporan</span>
                    </div>
                </a>

                @if($isAdminOrSuperAdmin)
                    <a href="{{ route('admin.reviews') }}"
                        class="sidebar-item {{ request()->routeIs('admin.reviews*') ? 'active' : '' }} w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition-all text-left">
                        <div class="flex items-center space-x-3">
                            <i class="fa-solid fa-star-half-stroke w-4 text-center text-slate-400"></i>
                            <span>Ulasan Pelanggan</span>
                        </div>
                    </a>

                    <a href="{{ route('admin.content') }}"
                        class="sidebar-item {{ request()->routeIs('admin.content*') ? 'active' : '' }} w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition-all text-left">
                        <div class="flex items-center space-x-3">
                            <i class="fa-solid fa-pen-to-square w-4 text-center text-slate-400"></i>
                            <span>Manajemen Konten</span>
                        </div>
                    </a>
                @endif

                @if($isSuperAdmin)
                    <a href="{{ route('admin.settings') }}"
                        class="sidebar-item {{ request()->routeIs('admin.settings*') ? 'active' : '' }} w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition-all text-left">
                        <div class="flex items-center space-x-3">
                            <i class="fa-solid fa-sliders w-4 text-center text-slate-400"></i>
                            <span>Pengaturan Sistem</span>
                        </div>
                    </a>
                @endif

            </nav>
        </div>

        <div class="p-4 border-t border-white/10 bg-black/20 shrink-0">
            <div class="flex items-center space-x-3 mb-3">
                <div
                    class="w-9 h-9 rounded-full bg-mm-blue text-white flex items-center justify-center font-bold text-xs ring-2 ring-white/20 shrink-0">
                    {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
                </div>
                <div class="overflow-hidden min-w-0">
                    <h5 class="text-xs font-bold text-white truncate">{{ Auth::user()->name ?? 'Admin MM' }}</h5>
                    <span
                        class="text-[10px] text-slate-400 block truncate">{{ Auth::user()->email ?? 'admin@mmentertainment.id' }}</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2 text-[11px] font-semibold">
                <a href="{{ route('home') }}" target="_blank"
                    class="py-1.5 px-2 bg-white/10 hover:bg-white/20 rounded-lg text-slate-200 text-center transition-colors flex items-center justify-center space-x-1">
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    <span>Web Publik</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                        class="w-full py-1.5 px-2 bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 rounded-lg text-center transition-colors flex items-center justify-center space-x-1">
                        <i class="fa-solid fa-right-from-bracket text-[10px]"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="flex-1 min-w-0 w-full lg:pl-64 flex flex-col min-h-screen">

        <header
            class="h-16 sm:h-20 bg-white border-b border-slate-200/80 sticky top-0 z-30 px-4 sm:px-6 lg:px-8 flex items-center shadow-sm">
            <div class="w-full max-w-7xl mx-auto flex items-center justify-between gap-3 min-w-0">

                <div class="flex items-center space-x-3 sm:space-x-4 min-w-0 flex-1">
                    <button type="button" id="sidebarToggleBtn" onclick="toggleSidebar()" aria-label="Buka menu" aria-expanded="false"
                        class="lg:hidden shrink-0 p-2 -ml-2 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>

                    <div class="min-w-0">
                        <h1 class="text-base sm:text-xl font-extrabold text-mm-navy leading-tight truncate" id="pageTitle">
                            {{ $resolvedHeaderTitle }}
                        </h1>
                        <div class="flex items-center space-x-1.5 sm:space-x-2 text-[11px] text-slate-400 mt-0.5 sm:mt-1 font-medium truncate">
                            <span>{{ $currentUser?->role->label() ?? 'Admin' }}</span>
                            <span>/</span>
                            <span class="text-mm-blue font-semibold truncate"
                                id="pageBreadcrumb">{{ $resolvedHeaderBreadcrumb }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center space-x-2 sm:space-x-3 shrink-0">

                    @livewire('admin.notification-bell')

                    @if(auth()->user()?->canManageBookings())
                        @if(request()->routeIs('admin.bookings*'))
                            <button type="button" onclick="window.Livewire && Livewire.dispatch('open-create-booking')" title="Booking Baru" aria-label="Booking Baru"
                                class="inline-flex bg-mm-navy hover:bg-mm-blue text-white text-xs font-bold px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl transition-all shadow-sm items-center space-x-1.5 sm:space-x-2 whitespace-nowrap">
                                <i class="fa-solid fa-plus text-xs"></i>
                                <span class="hidden sm:inline">Booking Baru</span>
                            </button>
                        @else
                            <a href="{{ route('admin.bookings', ['create' => 1]) }}" title="Booking Baru" aria-label="Booking Baru"
                                class="inline-flex bg-mm-navy hover:bg-mm-blue text-white text-xs font-bold px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl transition-all shadow-sm items-center space-x-1.5 sm:space-x-2 whitespace-nowrap">
                                <i class="fa-solid fa-plus text-xs"></i>
                                <span class="hidden sm:inline">Booking Baru</span>
                            </a>
                        @endif
                    @endif

                </div>
            </div>
        </header>

        <main class="flex-1 w-full min-w-0 px-4 py-5 sm:p-6 lg:p-8">
            <div class="w-full max-w-7xl mx-auto min-w-0">
                {{ $slot ?? '' }}
                @yield('admin_content')
            </div>
        </main>

    </div>

    <div id="toast"
        class="fixed bottom-4 right-4 left-4 sm:left-auto sm:bottom-6 sm:right-6 z-50 max-w-sm bg-mm-navy text-white px-5 py-3.5 sm:px-6 sm:py-4 rounded-2xl shadow-2xl flex items-center space-x-3 hidden transform transition-all duration-300">
        <div id="toastIcon"
            class="w-8 h-8 rounded-full bg-green-500/20 text-green-400 flex items-center justify-center shrink-0">
            <i class="fa-solid fa-check"></i>
        </div>
        <span id="toastMsg" class="text-sm font-semibold break-words min-w-0">Berhasil!</span>
    </div>

    @livewireScripts
    <script src="{{ asset('js/webpush-client.js') }}"></script>
    <script>
        function toggleSidebar(forceOpen) {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            if (!sidebar) return;

            const isClosed = sidebar.classList.contains('-translate-x-full');
            const shouldOpen = typeof forceOpen === 'boolean' ? forceOpen : isClosed;

            if (shouldOpen) {
                sidebar.classList.remove('-translate-x-full');
                if (backdrop) backdrop.classList.remove('hidden');
                if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
                if (window.innerWidth < 1024) document.body.classList.add('overflow-hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                if (backdrop) backdrop.classList.add('hidden');
                if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('overflow-hidden');
            }
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && window.innerWidth < 1024) {
                toggleSidebar(false);
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                const backdrop = document.getElementById('sidebarBackdrop');
                if (backdrop) backdrop.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        });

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
            const { type = 'success', message } = event.detail || {};

            if (message) showToast(message, type);
        });

        @if (session('success'))
            document.addEventListener('DOMContentLoaded', () => showToast("{{ session('success') }}", 'success'));
        @endif
        @if (session('error'))
            document.addEventListener('DOMContentLoaded', () => showToast("{{ session('error') }}", 'error'));
        @endif
        @if (session('info'))
            document.addEventListener('DOMContentLoaded', () => showToast("{{ session('info') }}", 'info'));
        @endif
    </script>
    <div data-webpush-enabled="{{ config('services.webpush.enabled') ? 'true' : 'false' }}"></div>
    @stack('scripts')
</body>

</html>
