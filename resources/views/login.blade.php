<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - TaniMaju</title>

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
</head>

<body class="bg-white text-slate-800 antialiased selection:bg-tani-lime selection:text-tani-dark min-h-screen flex flex-col">

<!-- NAVBAR -->
<header class="border-b border-slate-100 bg-white/95 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center justify-between h-16 md:h-20 text-sm font-medium text-slate-700">
            <!-- Brand Logo -->
            <a href="/" class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-tani-dark text-tani-lime flex items-center justify-center font-serif font-extrabold text-base sm:text-lg shadow-sm">
                    T
                </div>
                <span class="font-serif font-extrabold text-lg sm:text-xl text-tani-dark tracking-tight">TaniMaju</span>
            </a>

            <!-- Tombol Kembali / Daftar -->
            <div class="flex items-center gap-2 sm:gap-3">
                <!-- Versi HP (Singkat) -->
                <a href="/" class="sm:hidden px-3 py-1.5 rounded-full text-xs text-slate-600 hover:text-tani-dark hover:bg-slate-50 transition whitespace-nowrap">
                    ← Beranda
                </a>
                <!-- Versi Tablet/Desktop (Lengkap) -->
                <a href="/" class="hidden sm:inline-block px-4 py-2 rounded-full text-slate-600 hover:text-tani-dark hover:bg-slate-50 transition whitespace-nowrap">
                    ← Kembali ke Beranda
                </a>

                <a href="/register" class="px-4 py-2 sm:px-5 sm:py-2.5 rounded-full bg-tani-soft text-tani-dark text-xs sm:text-sm font-semibold hover:bg-tani-lime transition whitespace-nowrap">
                    Daftar Akun
                </a>
            </div>
        </nav>
    </div>
</header>

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8 py-8 md:py-12">
        <div class="max-w-5xl w-full grid grid-cols-1 lg:grid-cols-12 rounded-[2rem] overflow-hidden border border-slate-200/80 shadow-xl bg-white">

            <!-- PANEL KIRI: Visual Branding TaniMaju -->
            <div class="hidden lg:flex lg:col-span-6 relative bg-gradient-to-b from-[#064E3B] via-[#136F56] to-[#A7CFC1] p-8 sm:p-10 flex flex-col justify-between overflow-hidden min-h-[420px] lg:min-h-[580px]">


                <!-- Lapisan Gradient Gelap agar Teks Tetap Kontras -->
                <div class="absolute inset-0 bg-gradient-to-b from-[#064E3B]/90 via-[#136F56]/40 to-transparent pointer-events-none"></div>

                <!-- Dekorasi Sparkles -->
                <svg class="absolute top-12 right-10 w-6 h-6 text-tani-lime animate-pulse z-10" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z" />
                </svg>
                <svg class="absolute bottom-36 left-8 w-5 h-5 text-tani-lime animate-pulse z-10" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z" />
                </svg>

                <!-- Header Branding (z-20 agar selalu di atas foto) -->
                <div class="relative z-20">
                    <h2 class="font-serif font-extrabold text-tani-lime text-4xl sm:text-6xl leading-tight tracking-tight">
                        TaniMaju
                    </h2>
                    <p class="text-emerald-50 text-base mt-3 leading-relaxed max-w-sm">
                        Kelola hasil panen, pantau pesanan, dan terhubung langsung dalam ekosistem pertanian lokal yang transparan.
                    </p>
                </div>

                <!-- TAMBAHAN: Foto Objek Orang/Petani (z-10: di atas background, di belakang card putih) -->
                <div class=" relative z-10 flex justify-center items-end mt-4 -mb-10 sm:-mb-12 pointer-events-none">
                    <img src="{{ asset('images/farmer.png') }}"
                        alt="Petani TaniMaju"
                        class="w-64 sm:w-72 lg:w-80 h-auto object-contain drop-shadow-2xl">
                </div>
            </div>

            <!-- PANEL KANAN: Form Login -->
            <div class="lg:col-span-6 p-8 sm:p-10 lg:p-12 flex flex-col justify-center">
                <div class="mb-7">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Selamat Datang Kembali</span>
                    <h1 class="font-serif font-extrabold text-2xl sm:text-3xl text-slate-900 mt-1">Masuk ke Akun Anda</h1>
                    <p class="text-sm text-slate-500 mt-1.5">Silakan masukkan email atau nomor HP dan kata sandi yang terdaftar.</p>
                </div>

                <!-- Alert Error Validation (Opsional untuk Laravel Blade) -->
                @if ($errors->any())
                <div class="mb-5 p-3.5 rounded-2xl bg-red-50 border border-red-200 text-xs text-red-700">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="/login" method="POST" class="space-y-5">
                    @csrf

                    <!-- Input Email -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-2">
                            Alamat Email
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                placeholder="nama@email.com"
                                class="w-full pl-11 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-tani-dark focus:ring-2 focus:ring-tani-dark/15 transition">
                        </div>
                    </div>

                    <!-- Input Password -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                                Kata Sandi
                            </label>
                            <a href="/forgot-password" class="text-xs font-semibold text-emerald-700 hover:text-tani-dark hover:underline">
                                Lupa kata sandi?
                            </a>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                placeholder="••••••••"
                                class="w-full pl-11 pr-11 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-tani-dark focus:ring-2 focus:ring-tani-dark/15 transition">
                            <!-- Toggle Lihat Password -->
                            <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600" aria-label="Tampilkan kata sandi">
                                <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Ingat Saya -->
                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-tani-dark focus:ring-tani-dark">
                            <span class="text-xs sm:text-sm text-slate-600">Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit" class="w-full flex items-center justify-center gap-3 bg-[#084C3E] hover:bg-[#05352B] text-white text-sm font-semibold py-3.5 px-6 rounded-full transition-all shadow-lg group">
                        <span>Masuk Sekarang</span>
                        <span class="w-6 h-6 rounded-full bg-tani-lime text-tani-dark flex items-center justify-center group-hover:translate-x-0.5 transition-transform">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                            </svg>
                        </span>
                    </button>
                </form>

                <!-- Link ke Halaman Daftar -->
                <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                    <p class="text-sm text-slate-600">
                        Belum memiliki akun TaniMaju?
                        <a href="/register" class="font-bold text-tani-dark hover:text-emerald-700 hover:underline ml-1">
                            Daftar di sini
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

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>

</html>