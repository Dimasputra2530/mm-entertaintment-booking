<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk / Daftar Akun - MM Entertainment</title>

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
            background-color: #0f172a;
        }

        ::-webkit-scrollbar {
            width: 5px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #0072ce;
            border-radius: 4px;
        }
    </style>
</head>

<body
    class="antialiased h-screen w-screen overflow-hidden flex items-center justify-center p-0 md:p-6 bg-slate-900 selection:bg-mm-blue selection:text-white">

    <div
        class="w-full max-w-5xl h-full md:h-[620px] bg-white md:rounded-3xl shadow-2xl border border-slate-800/20 overflow-hidden grid grid-cols-1 lg:grid-cols-12 relative">

        <div class="hidden lg:flex lg:col-span-5 relative flex-col justify-between p-10 text-white bg-cover bg-center"
            style="background-image: linear-gradient(rgba(16, 28, 66, 0.82), rgba(16, 28, 66, 0.92)), url('{{ asset('assets/hero.jpeg') }}');">

            <div class="absolute -top-16 -right-16 w-52 h-52 bg-mm-blue/30 rounded-full blur-3xl pointer-events-none">
            </div>

            <div class="relative z-10">
                <a href="{{ route('home') }}" class="inline-flex items-center space-x-3 group">
                    <div
                        class="w-11 h-11 bg-white rounded-xl shadow p-1 border border-white/20 flex items-center justify-center transition-transform group-hover:scale-105">
                        <img src="{{ asset('assets/logo.png') }}" alt="MM Entertainment Logo"
                            class="w-full h-full object-contain rounded-lg">
                    </div>
                    <div>
                        <span class="text-lg font-extrabold tracking-tight text-white block leading-none">MM</span>
                        <span
                            class="text-[9px] font-bold tracking-widest text-slate-300 uppercase block mt-0.5">ENTERTAINMENT</span>
                    </div>
                </a>
            </div>

            <div class="relative z-10 my-auto py-6">
                <span
                    class="inline-flex items-center space-x-1.5 bg-white/10 backdrop-blur-md px-3 py-1 rounded-full text-mm-cyan text-[10px] font-bold mb-3">
                    <i class="fa-solid fa-hotel text-[10px]"></i>
                    <span>PORTAL RESMI MM ENTERTAINMENT</span>
                </span>
                <h1 class="text-2xl font-extrabold leading-tight text-white mb-3">
                    Ruang Eksklusif untuk Momen Spesial Anda
                </h1>
                <p class="text-xs text-slate-300 leading-relaxed mb-6">
                    Akses mudah untuk reservasi Function Hall, Meeting Room, dan Guest House di MM
                    Entertainment Indramayu.
                </p>

                <div class="space-y-2.5 text-xs">
                    <div class="flex items-center space-x-2.5 text-slate-200">
                        <i class="fa-solid fa-circle-check text-mm-cyan text-xs"></i>
                        <span>E-Ticket & Invoice Resmi otomatis terbit</span>
                    </div>
                    <div class="flex items-center space-x-2.5 text-slate-200">
                        <i class="fa-solid fa-circle-check text-mm-cyan text-xs"></i>
                        <span>Jadwal reservasi tersimpan di sistem</span>
                    </div>
                    <div class="flex items-center space-x-2.5 text-slate-200">
                        <i class="fa-solid fa-circle-check text-mm-cyan text-xs"></i>
                        <span>Pembayaran aman via Midtrans Payment</span>
                    </div>
                </div>
            </div>

            <div
                class="relative z-10 pt-4 border-t border-white/15 flex items-center justify-between text-[11px] text-slate-300">
                <span class="font-bold text-white">&copy; 2026 MM Entertainment Indramayu</span>
            </div>

        </div>

        <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-between h-full overflow-y-auto">

            <div class="my-auto py-2">

                <div class="mb-5">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-mm-navy leading-tight" id="formHeaderTitle">
                        Masuk ke Akun Anda
                    </h2>
                    <p class="text-xs text-slate-500 mt-1" id="formHeaderSub">
                        Silakan masuk untuk melanjutkan proses pemesanan & dashboard.
                    </p>
                </div>

                @if ($errors->any())
                    <div
                        class="mb-4 p-3.5 bg-rose-50 border border-rose-200 rounded-2xl flex items-start space-x-2.5 text-rose-700 text-xs">
                        <i class="fa-solid fa-circle-exclamation mt-0.5 text-rose-500 shrink-0"></i>
                        <div>
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (session('info'))
                    <div
                        class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded-2xl flex items-center space-x-2 text-blue-700 text-xs">
                        <i class="fa-solid fa-circle-info text-blue-500"></i>
                        <span>{{ session('info') }}</span>
                    </div>
                @endif

                <div class="flex items-center space-x-2 p-1 bg-slate-100 rounded-2xl mb-5">
                    <button type="button" onclick="switchAuthTab('login')" id="tabBtnLogin"
                        class="flex-1 py-2 rounded-xl font-bold text-xs transition-all bg-white text-mm-navy shadow-sm">
                        <i class="fa-solid fa-arrow-right-to-bracket mr-1 text-xs"></i>
                        <span>Masuk / Login</span>
                    </button>
                    <button type="button" onclick="switchAuthTab('register')" id="tabBtnRegister"
                        class="flex-1 py-2 rounded-xl font-bold text-xs transition-all text-slate-500 hover:text-mm-navy">
                        <i class="fa-solid fa-user-plus mr-1 text-xs"></i>
                        <span>Daftar Akun Baru</span>
                    </button>
                </div>

                <form id="loginForm" method="POST" action="{{ route('login') }}" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                            Email atau No. WhatsApp <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" name="email" id="loginEmail" required
                                placeholder="nama@email.com atau 08123456789" value="{{ old('email') }}"
                                class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue focus:bg-white transition-all">
                            <i
                                class="fa-regular fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                                Kata Sandi <span class="text-rose-500">*</span>
                            </label>
                        </div>
                        <div class="relative">
                            <input type="password" name="password" id="loginPassword" required
                                placeholder="Masukkan kata sandi"
                                class="w-full pl-9 pr-9 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue focus:bg-white transition-all">
                            <i
                                class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                            <button type="button" onclick="togglePasswordVisibility('loginPassword', this)"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                <i class="fa-regular fa-eye text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-0.5">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" name="remember" value="1" checked
                                class="w-3.5 h-3.5 text-mm-blue rounded border-slate-300 focus:ring-mm-blue">
                            <span class="text-[11px] text-slate-600">Ingat saya</span>
                        </label>
                    </div>

                    <button type="submit"
                        class="w-full bg-mm-navy hover:bg-mm-blue text-white font-bold text-xs sm:text-sm py-3 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center justify-center space-x-2 mt-2">
                        <span>Masuk ke Sistem</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </form>

                <form id="registerForm" method="POST" action="{{ route('register') }}" class="space-y-3 hidden">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                            Nama Lengkap Sesuai KTP <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" name="name" id="regName" required
                                placeholder="Contoh: Ahmad Fahri" value="{{ old('name') }}"
                                class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue focus:bg-white transition-all">
                            <i
                                class="fa-regular fa-user absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                                No. WhatsApp Aktif <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="tel" name="phone" id="regPhone" required
                                    placeholder="081234567890" value="{{ old('phone') }}"
                                    class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue focus:bg-white transition-all">
                                <i
                                    class="fa-brands fa-whatsapp absolute left-3 top-1/2 -translate-y-1/2 text-emerald-500 text-xs"></i>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                                Alamat Email <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="email" name="email" id="regEmail" required
                                    placeholder="nama@email.com" value="{{ old('email') }}"
                                    class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue focus:bg-white transition-all">
                                <i
                                    class="fa-regular fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                            Buat Kata Sandi Baru <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="regPassword" required
                                placeholder="Minimal 8 karakter"
                                class="w-full pl-9 pr-9 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:border-mm-blue focus:bg-white transition-all">
                            <i
                                class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                            <button type="button" onclick="togglePasswordVisibility('regPassword', this)"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                <i class="fa-regular fa-eye text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-mm-blue hover:bg-mm-navy text-white font-bold text-xs sm:text-sm py-3 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center justify-center space-x-2 mt-2">
                        <span>Daftar Sekarang</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </form>

            </div>

            <div class="text-center pt-3 border-t border-slate-100">
                <a href="{{ route('home') }}"
                    class="text-xs font-semibold text-slate-500 hover:text-mm-blue transition-colors inline-flex items-center space-x-1">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    <span>Kembali ke Halaman Utama</span>
                </a>
            </div>

        </div>

    </div>

    <script>
        function switchAuthTab(tab) {
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');
            const tabBtnLogin = document.getElementById('tabBtnLogin');
            const tabBtnRegister = document.getElementById('tabBtnRegister');
            const title = document.getElementById('formHeaderTitle');
            const sub = document.getElementById('formHeaderSub');

            if (tab === 'login') {
                loginForm.classList.remove('hidden');
                registerForm.classList.add('hidden');
                tabBtnLogin.className =
                    "flex-1 py-2 rounded-xl font-bold text-xs transition-all bg-white text-mm-navy shadow-sm";
                tabBtnRegister.className =
                    "flex-1 py-2 rounded-xl font-bold text-xs transition-all text-slate-500 hover:text-mm-navy";
                title.innerText = "Masuk ke Akun Anda";
                sub.innerText = "Silakan masuk untuk melanjutkan proses pemesanan & dashboard.";
            } else {
                loginForm.classList.add('hidden');
                registerForm.classList.remove('hidden');
                tabBtnRegister.className =
                    "flex-1 py-2 rounded-xl font-bold text-xs transition-all bg-white text-mm-navy shadow-sm";
                tabBtnLogin.className =
                    "flex-1 py-2 rounded-xl font-bold text-xs transition-all text-slate-500 hover:text-mm-navy";
                title.innerText = "Buat Akun Baru";
                sub.innerText = "Lengkapi data di bawah ini untuk mendaftarkan akun reservasi Anda.";
            }
        }

        function togglePasswordVisibility(fieldId, btn) {
            const field = document.getElementById(fieldId);
            const icon = btn.querySelector('i');
            if (field.type === 'password') {
                field.type = 'text';
                icon.className = 'fa-regular fa-eye-slash text-xs';
            } else {
                field.type = 'password';
                icon.className = 'fa-regular fa-eye text-xs';
            }
        }
    </script>
</body>

</html>
