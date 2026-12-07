<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - TaniMaju</title>

    <!-- Google Fonts: Plus Jakarta Sans & Fraunces -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Fraunces"', 'serif'],
                    },
                    colors: {
                        tani: {
                            dark: '#0A4D3C',
                            forest: '#146B54',
                            lime: '#A3F06C',
                            soft: '#EBF5F0',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js Cloak -->
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-white text-slate-800 antialiased selection:bg-tani-lime selection:text-tani-dark min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <header class="border-b border-slate-100 bg-white/95 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center justify-between h-16 md:h-20 text-sm font-medium text-slate-700">
                <!-- Brand Logo -->
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0">
                    <div class="w-9 h-9 rounded-xl bg-tani-dark text-tani-lime flex items-center justify-center font-serif font-extrabold text-lg shadow-sm">
                        T
                    </div>
                    <span class="font-serif font-extrabold text-xl text-tani-dark tracking-tight">TaniMaju</span>
                </a>

                <!-- Tombol Navigasi -->
                <div class="flex items-center space-x-3">
                    <a href="{{ url('/') }}" class="hidden sm:inline-block px-4 py-2 rounded-full text-slate-600 hover:text-tani-dark hover:bg-slate-50 transition">
                        ← Kembali ke Beranda
                    </a>
                    <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="px-5 py-2.5 rounded-full bg-tani-soft text-tani-dark font-semibold hover:bg-tani-lime transition">
                        Masuk Akun
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8 py-8 md:py-12">
        <div class="max-w-6xl w-full grid grid-cols-1 lg:grid-cols-12 rounded-[2rem] overflow-hidden border border-slate-200/80 shadow-xl bg-white">

            <!-- PANEL KIRI: Visual Branding TaniMaju -->
            <div class="hidden lg:flex lg:col-span-5 relative bg-[#11654A] p-8 sm:p-10 flex flex-col justify-between overflow-hidden min-h-[480px]">
                <!-- Dekorasi Sparkles -->
                <svg class="absolute top-12 right-10 w-6 h-6 text-tani-lime animate-pulse z-10" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z" />
                </svg>
                <svg class="absolute bottom-28 left-8 w-5 h-5 text-tani-lime animate-pulse z-10" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z" />
                </svg>

                <!-- Header Branding -->
                <div class="relative z-20">
                    <h2 class="font-serif font-extrabold text-tani-lime text-4xl sm:text-6xl leading-tight tracking-tight">
                        TaniMaju
                    </h2>
                    <p class="text-emerald-50 text-base mt-3 leading-relaxed">
                        Mulai perjalanan Anda dalam ekosistem e-commerce hasil pertanian yang menghubungkan petani lokal langsung dengan pembeli.
                    </p>
                </div>

                <!-- Foto Objek Petani -->
                <div class="relative z-10 flex justify-center items-end -mb-8 sm:-mb-10 pointer-events-none">
                    <img src="{{ asset('images/farmer.png') }}"
                        alt="Petani TaniMaju"
                        class="w-64 sm:w-72 lg:w-auto h-auto lg:h-[500px] object-contain drop-shadow-2xl">
                </div>
            </div>

            <!-- PANEL KANAN: Multi-Step Form -->
            <div class="lg:col-span-7 p-8 sm:p-10 lg:p-12 flex flex-col justify-center"
                x-data="{
                    step: @js($errors->any() ? 2 : 1),
                    role: @js(old('role', request('role', 'pembeli')))
                }">

                <!-- Header Step -->
                <div class="mb-8">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700"
                        x-text="step === 1 ? 'Langkah 01 — Pilih Peran' : 'Langkah 02 — Data Akun'">
                    </span>
                    <h1 class="font-serif font-extrabold text-2xl sm:text-3xl text-slate-900 mt-1"
                        x-text="step === 1 ? 'Mulai Bersama TaniMaju' : 'Lengkapi Data Anda'">
                    </h1>
                    <p class="text-sm text-slate-500 mt-2"
                        x-text="step === 1 ? 'Pilih jenis akun yang sesuai dengan kebutuhan Anda.' : 'Masukkan informasi berikut untuk membuat akun TaniMaju.'">
                    </p>
                </div>

                <!-- Progress Indicator -->
                <div class="flex items-center gap-3 mb-8">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all"
                            :class="step >= 1 ? 'bg-tani-dark text-white' : 'bg-slate-100 text-slate-400'">
                            01
                        </div>
                        <span class="text-xs font-semibold" :class="step === 1 ? 'text-tani-dark' : 'text-slate-400'">
                            Pilih Peran
                        </span>
                    </div>

                    <div class="flex-1 h-1 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-tani-dark rounded-full transition-all duration-500"
                            :style="step === 2 ? 'width: 100%' : 'width: 0%'">
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all"
                            :class="step === 2 ? 'bg-tani-dark text-white' : 'bg-slate-100 text-slate-400'">
                            02
                        </div>
                        <span class="text-xs font-semibold" :class="step === 2 ? 'text-tani-dark' : 'text-slate-400'">
                            Data Akun
                        </span>
                    </div>
                </div>

                <!-- Form Registrasi -->
                <form action="{{ url('/register') }}" method="POST" class="w-full">
                    @csrf

                    <!-- ================================== -->
                    <!-- SLIDE 1: PILIH ROLE -->
                    <!-- ================================== -->
                    <div x-show="step === 1"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-x-5"
                        x-transition:enter-end="opacity-100 translate-x-0"
                        x-cloak>

                        <div class="mb-6">
                            <h2 class="text-base font-bold text-slate-800">Anda ingin bergabung sebagai?</h2>
                            <p class="hidden lg:flex text-sm text-slate-500 mt-1">Pilih peran untuk menyesuaikan pengalaman penggunaan TaniMaju.</p>
                        </div>

                        <!-- Role Options (Layout Vertikal Melebar seperti Referensi) -->
                        <div class="space-y-3.5">
                            <!-- Opsi: Pembeli -->
                            <label class="relative block cursor-pointer group">
                                <input type="radio" name="role" value="pembeli" x-model="role" required class="peer sr-only">

                                <div class="relative flex items-center gap-4 p-4 sm:p-5 rounded-2xl border-2 border-slate-200 bg-white transition-all duration-300 hover:border-tani-soft hover:bg-emerald-50/30 peer-checked:border-tani-dark peer-checked:bg-emerald-50/50 peer-checked:shadow-md peer-checked:shadow-tani-dark/5">
                                    <!-- Icon Pembeli (Kiri) -->
                                    <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-105">
                                        <svg class="w-6 h-6 text-tani-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 3h2l2.4 12.2a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 8H6" />
                                            <circle cx="10" cy="20" r="1" stroke-width="1.6" />
                                            <circle cx="18" cy="20" r="1" stroke-width="1.6" />
                                        </svg>
                                    </div>

                                    <!-- Teks Judul & Subjudul (Kanan) -->
                                    <div class="flex-1 pr-6">
                                        <h3 class="text-sm sm:text-base font-bold text-slate-800">Pembeli</h3>
                                        <p class="hidden lg:flex text-xs text-slate-500 mt-0.5 leading-relaxed">
                                            Belanja sayur, buah, dan hasil panen segar langsung dari petani lokal.
                                        </p>
                                    </div>

                                    <!-- Check Icon (Pojok Kanan) -->
                                    <div class="w-6 h-6 rounded-full bg-tani-dark text-white items-center justify-center shrink-0 transition-all"
                                        :class="role === 'pembeli' ? 'flex' : 'hidden'">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 12l4 4L19 6" />
                                        </svg>
                                    </div>
                                </div>
                            </label>

                            <!-- Opsi: Petani -->
                            <label class="relative block cursor-pointer group">
                                <input type="radio" name="role" value="petani" x-model="role" class="peer sr-only">

                                <div class="relative flex items-center gap-4 p-4 sm:p-5 rounded-2xl border-2 border-slate-200 bg-white transition-all duration-300 hover:border-tani-soft hover:bg-emerald-50/30 peer-checked:border-tani-dark peer-checked:bg-emerald-50/50 peer-checked:shadow-md peer-checked:shadow-tani-dark/5">
                                    <!-- Icon Petani (Kiri) -->
                                    <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-105">
                                        <svg class="w-6 h-6 text-tani-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 21c0-6 0-10 7-15-1 7-4 11-7 11" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 21C12 14 8 10 4 9c0 7 3 11 8 12" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 21v-7" />
                                        </svg>
                                    </div>

                                    <!-- Teks Judul & Subjudul (Kanan) -->
                                    <div class="flex-1 pr-6">
                                        <h3 class="text-sm sm:text-base font-bold text-slate-800">Petani</h3>
                                        <p class="hidden lg:flex text-xs text-slate-500 mt-0.5 leading-relaxed">
                                            Kelola dan pasarkan hasil panen Anda ke jangkauan pembeli lebih luas.
                                        </p>
                                    </div>

                                    <!-- Check Icon (Pojok Kanan) -->
                                    <div class="w-6 h-6 rounded-full bg-tani-dark text-white items-center justify-center shrink-0 transition-all"
                                        :class="role === 'petani' ? 'flex' : 'hidden'">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 12l4 4L19 6" />
                                        </svg>
                                    </div>
                                </div>
                            </label>
                        </div>

                        <!-- Info Alert -->
                        <div class="flex items-start gap-3 mt-6 p-4 rounded-xl bg-emerald-50 border border-emerald-100">
                            <svg class="w-5 h-5 text-emerald-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" stroke-width="1.7" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 11v5m0-8h.01" />
                            </svg>
                            <p class="text-xs text-emerald-800 leading-relaxed">
                                Pastikan memilih peran yang sesuai. Pilihan ini akan menentukan fitur dan dashboard yang akan Anda gunakan.
                            </p>
                        </div>

                        <!-- Next Button -->
                        <button type="button"
                            @click="if (role) step = 2"
                            class="w-full mt-7 flex items-center justify-center gap-3 bg-[#084C3E] hover:bg-[#05352B] text-white text-sm font-semibold py-3.5 px-6 rounded-full transition-all shadow-lg group">
                            <span>Lanjutkan</span>
                            <span class="w-7 h-7 rounded-full bg-tani-lime text-tani-dark flex items-center justify-center group-hover:translate-x-1 transition-transform">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        </button>
                    </div>

                    <!-- ================================== -->
                    <!-- SLIDE 2: INPUT DATA -->
                    <!-- ================================== -->
                    <div x-show="step === 2"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-x-5"
                        x-transition:enter-end="opacity-100 translate-x-0"
                        x-cloak>

                        <!-- Error Validation -->
                        @if ($errors->any())
                        <div class="mb-5 p-3.5 rounded-2xl bg-red-50 border border-red-200 text-xs text-red-700">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <!-- Selected Role Banner -->
                        <div class="flex items-center justify-between p-3.5 mb-5 rounded-xl bg-emerald-50 border border-emerald-100">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-white flex items-center justify-center">
                                    <svg class="w-5 h-5 text-tani-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21v-7m0 7c-5-1-8-5-8-12 4 1 8 5 8 12zm0-5c0-6 3-10 7-10-1 7-4 10-7 10z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[10px] text-slate-500 uppercase font-bold">Mendaftar sebagai</p>
                                    <p class="text-sm font-bold text-tani-dark" x-text="role === 'petani' ? 'Petani' : 'Pembeli'"></p>
                                </div>
                            </div>

                            <button type="button" @click="step = 1" class="text-xs font-semibold text-tani-dark hover:underline">
                                Ubah Peran
                            </button>
                        </div>

                        <!-- Nama Lengkap -->
                        <div class="mb-4">
                            <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                                Nama Lengkap
                            </label>
                            <input type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                placeholder="Masukkan nama lengkap"
                                autocomplete="name"
                                class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-tani-dark focus:ring-2 focus:ring-tani-dark/15 transition">
                        </div>

                        <!-- Email & Phone -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                                    Alamat Email
                                </label>
                                <input type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="nama@email.com"
                                    autocomplete="email"
                                    class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-tani-dark focus:ring-2 focus:ring-tani-dark/15 transition">
                            </div>

                            <div>
                                <label for="phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                                    Nomor WhatsApp / HP
                                </label>
                                <input type="tel"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    required
                                    placeholder="0812xxxxxxxx"
                                    autocomplete="tel"
                                    class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-tani-dark focus:ring-2 focus:ring-tani-dark/15 transition">
                            </div>
                        </div>

                        <!-- Password & Konfirmasi -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                                    Kata Sandi
                                </label>
                                <div class="relative">
                                    <input type="password"
                                        id="password"
                                        name="password"
                                        required
                                        minlength="8"
                                        placeholder="Minimal 8 karakter"
                                        autocomplete="new-password"
                                        class="w-full px-4 py-3 pr-10 rounded-xl bg-slate-50 border border-slate-200 text-sm placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-tani-dark focus:ring-2 focus:ring-tani-dark/15 transition">

                                    <button type="button"
                                        onclick="togglePassword('password')"
                                        aria-label="Tampilkan kata sandi"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                                    Konfirmasi Kata Sandi
                                </label>
                                <div class="relative">
                                    <input type="password"
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        required
                                        minlength="8"
                                        placeholder="Ulangi kata sandi"
                                        autocomplete="new-password"
                                        class="w-full px-4 py-3 pr-10 rounded-xl bg-slate-50 border border-slate-200 text-sm placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-tani-dark focus:ring-2 focus:ring-tani-dark/15 transition">

                                    <button type="button"
                                        onclick="togglePassword('password_confirmation')"
                                        aria-label="Tampilkan konfirmasi kata sandi"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Terms & Conditions -->
                        <div class="pt-1 mb-5">
                            <label class="inline-flex items-start gap-2.5 cursor-pointer select-none">
                                <input type="checkbox"
                                    name="terms"
                                    value="1"
                                    required
                                    class="mt-0.5 w-4 h-4 rounded border-slate-300 text-tani-dark focus:ring-tani-dark">
                                <span class="text-xs text-slate-600 leading-relaxed">
                                    Saya menyetujui
                                    <a href="#" class="font-semibold text-tani-dark hover:underline">Syarat & Ketentuan</a>
                                    serta
                                    <a href="#" class="font-semibold text-tani-dark hover:underline">Kebijakan Privasi</a>
                                    TaniMaju.
                                </span>
                            </label>
                        </div>

                        <!-- Button Actions -->
                        <div class="flex items-center gap-3">
                            <button type="button"
                                @click="step = 1"
                                class="px-5 py-3.5 rounded-full border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                                Kembali
                            </button>

                            <button type="submit"
                                class="flex-1 flex items-center justify-center gap-3 bg-[#084C3E] hover:bg-[#05352B] text-white text-sm font-semibold py-3.5 px-5 rounded-full transition-all shadow-lg group">
                                <span>Buat Akun Sekarang</span>
                                <span class="w-6 h-6 rounded-full bg-tani-lime text-tani-dark flex items-center justify-center group-hover:translate-x-0.5 transition-transform">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                    </svg>
                                </span>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Login Link -->
                <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                    <p class="text-sm text-slate-600">
                        Sudah punya akun TaniMaju?
                        <a href="{{ Route::has('login') ? route('login') : url('/login') }}"
                            class="font-bold text-tani-dark hover:text-emerald-700 hover:underline ml-1">
                            Masuk di sini
                        </a>
                    </p>
                </div>
            </div>

        </div>
    </main>

    <!-- FOOTER SINGKAT -->
    <footer class="py-6 text-center text-xs text-slate-500 border-t border-slate-100">
        &copy; {{ date('Y') }} TaniMaju. Memberdayakan Petani Lokal Indonesia.
    </footer>

    <!-- Scripts -->
    <script>
        function togglePassword(fieldId) {
            const input = document.getElementById(fieldId);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js"></script>
</body>

</html>