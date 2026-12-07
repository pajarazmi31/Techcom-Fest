<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaniMaju - Platform E-Commerce Hasil Panen Petani Langsung</title>

    <!-- Google Fonts: Plus Jakarta Sans & Fraunces -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Ganti dengan @vite(['resources/css/app.css', 'resources/js/app.js']) jika sudah build Vite) -->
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
                            dark: '#0A4D3C', // Hijau tua utama
                            forest: '#146B54', // Hijau gradasi tengah
                            lime: '#A3F06C', // Hijau cerah aksen & judul besar
                            soft: '#EBF5F0', // Hijau lembut background card
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-white text-slate-800 antialiased selection:bg-tani-lime selection:text-tani-dark">

    <!-- =======================================================================
1. NAVBAR (NAVIGASI RESPONSIVE)
======================================================================= -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center justify-between h-16 md:h-20 text-sm font-medium text-slate-700">
                <!-- Brand Logo -->
                <a href="#beranda" class="flex items-center gap-2.5 shrink-0">
                    <div class="w-9 h-9 rounded-xl bg-tani-dark text-tani-lime flex items-center justify-center font-serif font-extrabold text-lg shadow-sm">
                        T
                    </div>
                    <span class="font-serif font-extrabold text-lg sm:text-xl text-tani-dark tracking-tight">TaniMaju</span>
                </a>

                <!-- Menu Tengah (Desktop) -->
                <div class="hidden lg:flex items-center space-x-7">
                    <a href="#beranda" class="hover:text-tani-dark transition">Beranda</a>
                    <a href="#tentang-kami" class="hover:text-tani-dark transition">Tentang Kami</a>
                    <a href="#cara-kerja" class="hover:text-tani-dark transition">Cara Kerja</a>
                    <a href="#produk-pertanian" class="hover:text-tani-dark transition">Produk Pertanian</a>
                    <a href="#fitur" class="hover:text-tani-dark transition">Fitur</a>
                    <a href="#faq" class="hover:text-tani-dark transition">FAQ</a>
                </div>

                <!-- Tombol Masuk & Daftar (Desktop & Tablet) + Hamburger (Mobile) -->
                <div class="flex items-center gap-2 sm:gap-3">
                    @auth
                    <a href="{{ url('/dashboard') }}" class="px-4 sm:px-5 py-2 sm:py-2.5 rounded-full bg-tani-dark text-white text-xs sm:text-sm font-semibold hover:bg-emerald-900 transition shadow-sm">
                        Dashboard Saya
                    </a>
                    @else
                    <a href="{{ Route::has('login') ? route('login') : '#' }}" class="px-4 py-2 rounded-full text-tani-dark font-semibold bg-tani-soft hover:bg-tani-dark hover:text-white transition">
                        Login
                    </a>
                    <a href="{{ Route::has('register') ? route('register') : '#' }}" class="hidden sm:inline-block px-4 sm:px-5 py-2 sm:py-2.5 rounded-full bg-tani-dark text-white text-xs sm:text-sm font-semibold hover:bg-emerald-900 transition shadow-sm">
                        Daftar
                    </a>
                    @endauth

                    <!-- Tombol Hamburger Mobile -->
                    <button id="mobile-menu-btn" type="button" aria-label="Buka Menu" class="lg:hidden inline-flex items-center justify-center p-2 rounded-xl text-slate-700 hover:bg-slate-100 focus:outline-none transition">
                        <svg id="icon-open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg id="icon-close" class="hidden w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </nav>
        </div>

        <!-- Dropdown Menu Mobile & Tablet -->
        <div id="mobile-menu" class="hidden lg:hidden bg-white border-t border-slate-100 px-4 pt-3 pb-6 space-y-2 shadow-lg">
            <a href="#beranda" class="mobile-link block px-3 py-2.5 rounded-xl text-slate-700 font-medium hover:bg-slate-50 hover:text-tani-dark">Beranda</a>
            <a href="#tentang-kami" class="mobile-link block px-3 py-2.5 rounded-xl text-slate-700 font-medium hover:bg-slate-50 hover:text-tani-dark">Tentang Kami</a>
            <a href="#cara-kerja" class="mobile-link block px-3 py-2.5 rounded-xl text-slate-700 font-medium hover:bg-slate-50 hover:text-tani-dark">Cara Kerja</a>
            <a href="#produk-pertanian" class="mobile-link block px-3 py-2.5 rounded-xl text-slate-700 font-medium hover:bg-slate-50 hover:text-tani-dark">Produk Pertanian</a>
            <a href="#fitur" class="mobile-link block px-3 py-2.5 rounded-xl text-slate-700 font-medium hover:bg-slate-50 hover:text-tani-dark">Fitur</a>
            <a href="#faq" class="mobile-link block px-3 py-2.5 rounded-xl text-slate-700 font-medium hover:bg-slate-50 hover:text-tani-dark">FAQ</a>

            @guest
            <div class="pt-3 border-t border-slate-100 flex flex-col sm:hidden gap-2">
                <a href="{{ Route::has('register') ? route('register') : '#' }}" class="w-full text-center px-4 py-2.5 rounded-full bg-tani-dark text-white font-semibold hover:bg-tani-soft hover:text-tani-dark transition">
                    Daftar
                </a>
            </div>
            @endguest
        </div>
    </header>

    <!-- =======================================================================
2. HERO SECTION
======================================================================= -->
    <section id="beranda" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-2">
        <!-- Tambahkan pb-14 sm:pb-20 agar bagian bawah hero punya ruang untuk ditumpuki card statistik -->
        <div class="relative rounded-3xl sm:rounded-[2rem] overflow-hidden bg-gradient-to-br from-[#064E3B] via-[#136F56] to-[#3B9478] min-h-[300px] sm:min-h-[460px] lg:min-h-[560px] flex items-center pt-8 pb-14 px-5 sm:pt-12 sm:pb-20 sm:px-10 lg:p-14 lg:pb-24 shadow-sm">

            <!-- Efek Ilustrasi Gunung/Lembah Halus di Latar Belakang -->
            <div class="absolute inset-0 opacity-20 pointer-events-none bg-[radial-gradient(circle_at_bottom_left,_#A7CFC1_0%,_transparent_60%)]"></div>

            <!-- Dekorasi Bintang 4 Sudut -->
            <svg class="hidden sm:block absolute top-12 right-[10%] lg:top-24 lg:right-[14%] w-5 h-5 lg:w-6 lg:h-6 text-[#9EE870] opacity-80 animate-pulse" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z" />
            </svg>
            <svg class="hidden sm:block absolute top-24 right-[18%] lg:top-40 lg:right-[20%] w-3.5 h-3.5 lg:w-4 lg:h-4 text-[#9EE870] opacity-60 animate-pulse" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z" />
            </svg>

            <!-- GRID UTAMA -->
            <div class="relative z-20 w-full grid grid-cols-12 items-center gap-4 lg:gap-6">

                <!-- 1. KOLOM KIRI: Judul Besar, Deskripsi & Tombol CTA -->
                <div class="col-span-7 sm:col-span-7 lg:col-span-6 space-y-3 sm:space-y-5 text-left z-30">
                    <h1 class="font-serif font-extrabold text-[#9EE870] text-[2.5rem] min-[375px]:text-[3rem] sm:text-[4.2rem] lg:text-[5.5rem] xl:text-[7.2rem] leading-[0.95] tracking-tight select-none drop-shadow-sm">
                        TaniMaju
                    </h1>

                    <p class="text-white/95 font-normal text-[10px] min-[375px]:text-xs sm:text-base lg:text-2xl leading-relaxed max-w-md">
                        Belanja ribuan hasil panen sayur, buah organik, dan beras segar langsung dari petani lokal dengan harga terbaik.
                    </p>

                    <div class="pt-1 sm:pt-2 flex justify-start">
                        <a href="#produk-pertanian" class="inline-flex items-center gap-2 sm:gap-4 bg-[#074B3A] hover:bg-[#043629] text-white text-xs sm:text-base font-semibold pl-4 sm:pl-6 pr-1.5 sm:pr-2.5 py-1.5 sm:py-2.5 rounded-full transition-all shadow-lg border border-white/10 group">
                            <span class="whitespace-nowrap">Belanja Sekarang</span>
                            <span class="w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-white text-[#074B3A] flex items-center justify-center shrink-0 group-hover:translate-x-0.5 transition-transform">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>

                <!-- 2. KOLOM KANAN: Floating Card Produk Unggulan (Desktop Only) -->
                <div class="hidden lg:flex lg:col-span-6 justify-end items-end lg:self-end lg:pt-36 z-30">
                    <a href="#produk-pertanian" class="w-60 bg-white/95 backdrop-blur-sm p-3.5 rounded-2xl shadow-2xl border border-white/80 hover:-translate-y-1 transition-transform">
                        <div class="h-32 w-full rounded-xl bg-slate-100 flex items-center justify-center overflow-hidden mb-3">
                            <img
                                src="https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=400&q=80"
                                alt="Paket Sayur Segar"
                                class="w-full h-full object-cover">
                        </div>
                        <h3 class="font-bold text-slate-900 text-sm">Paket Sayur Segar</h3>
                        <div class="flex items-center justify-between mt-1">
                            <span class="font-extrabold text-[#084C3E] text-sm">Rp 35.000</span>
                            <span class="text-[11px] text-slate-400 line-through">Rp 48.000</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- 3. FOTO MODEL PETANI -->
            <div class="absolute bottom-0 -right-4 sm:right-2 lg:right-auto lg:left-[42%] xl:left-[45%] z-10 flex justify-end lg:justify-center pointer-events-none">
                <img
                    src="{{ asset('images/farmer.png') }}"
                    alt="Petani dan Hasil Panen Segar TaniMaju"
                    class="h-[225px] min-[375px]:h-[275px] sm:h-[380px] lg:h-[490px] xl:h-[530px] w-auto object-contain object-bottom drop-shadow-2xl">
            </div>

        </div>
    </section>

    <!-- =======================================================================
     3. STATISTIK PLATFORM (OVERLAP KE ATAS MENYAMBUNG HERO SECTION)
======================================================================= -->
    @php
    $totalPetani = $stats['total_petani'] ?? 0;
    $totalProduk = $stats['total_produk'] ?? 0;
    $totalTransaksi = $stats['total_transaksi'] ?? 0;
    $totalWilayah = $stats['total_wilayah'] ?? 0;

    $formatStat = function ($angka) {
    if ($angka >= 1000) {
    $k = $angka / 1000;
    $formatted = fmod($k, 1) == 0 ? number_format($k, 0) : number_format($k, 1);
    return $formatted . 'K+';
    }
    return number_format($angka, 0, ',', '.');
    };
    @endphp

    <!-- KUNCI UTAMA: '-mt-10 sm:-mt-14 lg:-mt-16' menarik section ini ke atas, 'relative z-30' membuatnya berada di depan Hero -->
    <section class="relative z-30 max-w-7xl mx-auto px-7 sm:px-12 lg:px-16 -mt-10 sm:-mt-14 lg:-mt-16">
        <!-- Kontainer Kapsul Hijau Tua -->
        <div class="rounded-2xl sm:rounded-[1.75rem] bg-[#135E37] p-3.5 sm:p-6 lg:p-7 shadow-xl ring-1 ring-[#064E3B]">
            <div class="grid grid-cols-4 divide-x divide-white/20 text-center">

                <!-- 1. PETANI -->
                <div class="flex flex-col items-center justify-center px-1 sm:px-2">
                    <svg class="w-5 h-5 sm:w-7 sm:h-7 lg:w-8 lg:h-8 text-[#9EE870] mb-1.5 sm:mb-2.5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17 8C8 10 5.9 16.17 3.82 21.34L5.71 22L6.66 19.7C7.14 19.87 7.64 20 8 20C19 20 22 3 22 3C21 5 14 5.25 9 6.25C4 7.25 2 11.5 2 13.5C2 15.5 3.75 17.25 3.75 17.25C7 8 17 8 17 8Z" />
                    </svg>
                    <p class="font-sans font-extrabold text-white text-base sm:text-2xl lg:text-3xl tracking-tight leading-none">
                        {{ $formatStat($totalPetani) }}
                    </p>
                    <p class="text-white/90 text-[10px] sm:text-xs lg:text-sm font-medium mt-1 sm:mt-1.5">
                        Petani
                    </p>
                </div>

                <!-- 2. PRODUK -->
                <div class="flex flex-col items-center justify-center px-1 sm:px-2">
                    <svg class="w-5 h-5 sm:w-7 sm:h-7 lg:w-8 lg:h-8 text-[#9EE870] mb-1.5 sm:mb-2.5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2L3 7V17L12 22L21 17V7L12 2ZM12 4.3L18.4 7.85L12 11.4L5.6 7.85L12 4.3ZM5 9.8L11 13.13V19.65L5 16.32V9.8ZM13 19.65V13.13L19 9.8V16.32L13 19.65Z" />
                    </svg>
                    <p class="font-sans font-extrabold text-white text-base sm:text-2xl lg:text-3xl tracking-tight leading-none">
                        {{ $formatStat($totalProduk) }}
                    </p>
                    <p class="text-white/90 text-[10px] sm:text-xs lg:text-sm font-medium mt-1 sm:mt-1.5">
                        Produk
                    </p>
                </div>

                <!-- 3. TRANSAKSI -->
                <div class="flex flex-col items-center justify-center px-1 sm:px-2">
                    <svg class="w-5 h-5 sm:w-7 sm:h-7 lg:w-8 lg:h-8 text-[#9EE870] mb-1.5 sm:mb-2.5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 18C5.9 18 5.01 18.9 5.01 20C5.01 21.1 5.9 22 7 22C8.1 22 9 21.1 9 20C9 18.9 8.1 18 7 18ZM1 2V4H3L6.6 11.59L5.25 14.04C5.09 14.32 5 14.65 5 15C5 16.1 5.9 17 7 17H19V15H7.42C7.28 15 7.17 14.89 7.17 14.75L7.2 14.63L8.1 13H15.55C16.3 13 16.96 12.59 17.3 11.97L20.88 5.48C20.96 5.34 21 5.17 21 5C21 4.45 20.55 4 20 4H5.21L4.27 2H1ZM17 18C15.9 18 15.01 18.9 15.01 20C15.01 21.1 15.9 22 17 22C18.1 22 19 21.1 19 20C19 18.9 18.1 18 17 18Z" />
                    </svg>
                    <p class="font-sans font-extrabold text-white text-base sm:text-2xl lg:text-3xl tracking-tight leading-none">
                        {{ $formatStat($totalTransaksi) }}
                    </p>
                    <p class="text-white/90 text-[10px] sm:text-xs lg:text-sm font-medium mt-1 sm:mt-1.5">
                        Transaksi
                    </p>
                </div>

                <!-- 4. WILAYAH -->
                <div class="flex flex-col items-center justify-center px-1 sm:px-2">
                    <svg class="w-5 h-5 sm:w-7 sm:h-7 lg:w-8 lg:h-8 text-[#9EE870] mb-1.5 sm:mb-2.5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C8.13 2 5 5.13 5 9C5 14.25 12 22 12 22C12 22 19 14.25 19 9C19 5.13 15.87 2 12 2ZM12 11.5C10.62 11.5 9.5 10.38 9.5 9C9.5 7.62 10.62 6.5 12 6.5C13.38 6.5 14.5 7.62 14.5 9C14.5 10.38 13.38 11.5 12 11.5Z" />
                    </svg>
                    <p class="font-sans font-extrabold text-white text-base sm:text-2xl lg:text-3xl tracking-tight leading-none">
                        {{ number_format($totalWilayah, 0, ',', '.') }}
                    </p>
                    <p class="text-white/90 text-[10px] sm:text-xs lg:text-sm font-medium mt-1 sm:mt-1.5">
                        Wilayah
                    </p>
                </div>

            </div>
        </div>
    </section>

<!-- =======================================================================
     4. PRODUK PERTANIAN UNGGULAN (GAYA MINIMALIS BERSIH + ALAMAT SINGKAT)
======================================================================= -->
<section id="produk-pertanian" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <!-- Header Section: Judul Kiri & Tombol Lihat Semua Kanan -->
    <div class="flex items-center justify-between gap-4 mb-6 sm:mb-8">
        <div>
            <h2 class="font-sans font-extrabold text-xl sm:text-2xl text-slate-900 tracking-tight">
                Produk Pertanian Unggulan
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Hasil panen segar langsung dari petani lokal pilihan.
            </p>
        </div>
        <a href="{{ url('/katalog') }}" class="shrink-0 px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200/80 text-slate-800 text-xs sm:text-sm font-semibold transition">
            Lihat Semua
        </a>
    </div>

    @php
    $sampleProducts = collect([
        (object)[
            'id' => 1,
            'nama' => 'Cabai Merah Keriting',
            'petani' => 'Pak Hendra',
            'lokasi' => 'Kawali, Ciamis',
            'harga_per_kg' => 38000,
            'harga_coret' => 45000,
            'stok_kg' => 120,
            'foto' => 'https://images.unsplash.com/photo-1588252303782-cb80119abd6d?auto=format&fit=crop&w=500&q=80'
        ],
        (object)[
            'id' => 2,
            'nama' => 'Beras Pandan Wangi',
            'petani' => 'Bu Siti Aminah',
            'lokasi' => 'Singaparna, Tasikmalaya',
            'harga_per_kg' => 14500,
            'harga_coret' => 16500,
            'stok_kg' => 500,
            'foto' => 'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=500&q=80'
        ],
        (object)[
            'id' => 3,
            'nama' => 'Jagung Manis Segar',
            'petani' => 'Pak Dedi',
            'lokasi' => 'Bayongbong, Garut',
            'harga_per_kg' => 8500,
            'harga_coret' => 10000,
            'stok_kg' => 300,
            'foto' => 'https://images.unsplash.com/photo-1551754655-cd27e38d2076?auto=format&fit=crop&w=500&q=80'
        ],
        (object)[
            'id' => 4,
            'nama' => 'Jahe Merah Organik',
            'petani' => 'Pak Rahmat',
            'lokasi' => 'Lembang, Bandung Barat',
            'harga_per_kg' => 26000,
            'harga_coret' => 32000,
            'stok_kg' => 85,
            'foto' => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=500&q=80'
        ],
        (object)[
            'id' => 5,
            'nama' => 'Jeruk Siam Madu',
            'petani' => 'Pak Agus',
            'lokasi' => 'Cilimus, Kuningan',
            'harga_per_kg' => 18000,
            'harga_coret' => 22000,
            'stok_kg' => 200,
            'foto' => 'https://images.unsplash.com/photo-1547514701-42782101795e?auto=format&fit=crop&w=500&q=80'
        ],
        (object)[
            'id' => 6,
            'nama' => 'Kopi Robusta Petik Merah',
            'petani' => 'KT Galunggung',
            'lokasi' => 'Cisayong, Tasikmalaya',
            'harga_per_kg' => 65000,
            'harga_coret' => 75000,
            'stok_kg' => 75,
            'foto' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?auto=format&fit=crop&w=500&q=80'
        ],
    ]);
    $productsList = $featuredProducts ?? $sampleProducts;
    @endphp

    <!-- GRID KARTU PRODUK (2 Kolom di Mobile, 3 di Tablet, 6 Kolom di Desktop Lebar) -->
    <div id="products-grid" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
        @foreach($productsList as $product)
        @php
            $hargaCoret = $product->harga_coret ?? null;
            $diskon = ($hargaCoret && $hargaCoret > $product->harga_per_kg)
                ? round((($hargaCoret - $product->harga_per_kg) / $hargaCoret) * 100)
                : null;
        @endphp

        <div class="group bg-white rounded-2xl border border-slate-200/90 p-3 sm:p-3.5 hover:border-emerald-600/50 hover:shadow-md transition-all flex flex-col justify-between">
            <div>
                <!-- Kotak Foto Produk Bersih -->
                <div class="relative aspect-square w-full rounded-xl bg-slate-50 overflow-hidden mb-3">
                    <img src="{{ $product->foto }}" alt="{{ $product->nama }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    
                    <!-- Indikator Stok Habis jika 0 -->
                    @if($product->stok_kg <= 0)
                    <div class="absolute inset-0 bg-white/75 backdrop-blur-[1px] flex items-center justify-center">
                        <span class="px-2.5 py-1 rounded-md bg-slate-800 text-white text-[10px] font-bold uppercase">Stok Habis</span>
                    </div>
                    @endif
                </div>

                <!-- Nama Produk -->
                <h3 class="font-bold text-slate-900 text-xs sm:text-sm leading-snug line-clamp-1" title="{{ $product->nama }}">
                    {{ $product->nama }}
                </h3>

                <!-- Satuan & Ketersediaan Stok -->
                <p class="text-[11px] text-slate-400 mt-0.5 truncate">
                    1 kg • Stok {{ $product->stok_kg }} kg
                </p>

                <!-- Keterangan Alamat Singkat -->
                <div class="flex items-center gap-1 text-[11px] text-slate-500 mt-1" title="{{ $product->lokasi }}">
                    <svg class="w-3 h-3 text-[#085A32] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="truncate">{{ $product->lokasi }}</span>
                </div>

                <!-- Baris Harga + Harga Coret + Label Diskon -->
                <div class="flex flex-wrap items-baseline gap-1.5 mt-2">
                    <span class="font-extrabold text-slate-900 text-xs sm:text-sm">
                        Rp{{ number_format($product->harga_per_kg, 0, ',', '.') }}
                    </span>

                    @if($hargaCoret)
                    <span class="text-[10px] text-slate-400 line-through">
                        Rp{{ number_format($hargaCoret, 0, ',', '.') }}
                    </span>
                    @endif

                    @if($diskon)
                    <span class="text-[10px] font-bold text-[#085A32]">
                        {{ $diskon }}% OFF
                    </span>
                    @endif
                </div>
            </div>

            <!-- Tombol Bawah Full-Width dengan Border Tipis & Ikon Keranjang -->
            <div class="mt-3">
                <a href="{{ Route::has('login') ? route('login') : '#' }}"
                   class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-2.5 rounded-xl bg-white hover:bg-[#085A32] text-slate-800 hover:text-white border border-slate-200 hover:border-[#085A32] text-[11px] sm:text-xs font-bold transition-colors">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span>Pesan Produk</span>
                </a>
            </div>
        </div>
        @endforeach
    </div>
</section>

    <!-- =======================================================================
     5. CARA KERJA TANIMAJU (LAYOUT 2 KARTU BERDAMPINGAN & VERTICAL STEPPER)
======================================================================= -->
    <section id="cara-kerja" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
        <!-- Header Section (Rata Kiri Sesuai Referensi) -->
        <div class="max-w-2xl mb-10 sm:mb-12 text-left">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Alur Ekosistem</span>
            <h2 class="font-serif font-extrabold text-2xl sm:text-4xl text-slate-900 mt-1 tracking-tight">
                Cara Kerja TaniMaju
            </h2>
            <p class="text-sm sm:text-base text-slate-500 mt-2.5 leading-relaxed">
                Langkah-langkah proses transaksi di TaniMaju untuk petani dan pembeli, yang disusun secara jelas dan mudah dipahami.
            </p>
        </div>

        <!-- Grid 2 Kartu Berdampingan (1 Kolom di Mobile, 2 Kolom di Tablet/Laptop) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">

            <!-- ===============================================================
             KARTU 1 (KIRI): ALUR PETANI (TEMA TERANG / PUTIH)
        =============================================================== -->
            <div class="rounded-3xl bg-white border border-slate-200/80 p-6 sm:p-10 shadow-xl shadow-slate-200/40 flex flex-col justify-between">
                <div>
                    <!-- Judul Kartu + Ikon -->
                    <div class="flex items-center gap-3 mb-8 sm:mb-9">
                        <div class="w-10 h-10 rounded-xl bg-[#E8F5E9] text-[#085A32] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M17 8C8 10 5.9 16.17 3.82 21.34L5.71 22L6.66 19.7C7.14 19.87 7.64 20 8 20C19 20 22 3 22 3C21 5 14 5.25 9 6.25C4 7.25 2 11.5 2 13.5C2 15.5 3.75 17.25 3.75 17.25C7 8 17 8 17 8Z" />
                            </svg>
                        </div>
                        <h3 class="font-sans font-extrabold text-xl sm:text-2xl text-slate-900">
                            Alur Petani
                        </h3>
                    </div>

                    <!-- Vertical Stepper Petani -->
                    @php
                    $petaniSteps = [
                    [
                    'num' => '1',
                    'title' => 'Daftar Akun',
                    'desc' => 'Petani membuat akun dan melengkapi profil lahan atau kelompok tani pada sistem.',
                    'badge_bg' => 'bg-[#085A32] text-white'
                    ],
                    [
                    'num' => '2',
                    'title' => 'Kelola Produk',
                    'desc' => 'Petani mengunggah foto hasil panen, mengatur ketersediaan stok kilogram, dan menentukan harga.',
                    'badge_bg' => 'bg-[#136F56] text-white'
                    ],
                    [
                    'num' => '3',
                    'title' => 'Verifikasi Pesanan',
                    'desc' => 'Petani memeriksa pesanan yang masuk dari pembeli dan mengonfirmasi kesiapan panen.',
                    'badge_bg' => 'bg-[#2E8B57] text-white'
                    ],
                    [
                    'num' => '4',
                    'title' => 'Pantau Penjualan',
                    'desc' => 'Sistem mencatat riwayat transaksi sehingga petani dapat memantau pengiriman dan pendapatan.',
                    'badge_bg' => 'bg-[#52B788] text-white'
                    ],
                    ];
                    @endphp

                    <div class="relative space-y-7">
                        @foreach($petaniSteps as $step)
                        <div class="relative flex items-start gap-4 sm:gap-5">
                            <!-- Garis Penghubung Vertikal -->
                            @if(!$loop->last)
                            <div class="absolute left-4 top-8 -bottom-7 w-[2px] bg-slate-200"></div>
                            @endif

                            <!-- Bulatan Nomor -->
                            <span class="relative z-10 w-8 h-8 rounded-full {{ $step['badge_bg'] }} font-sans font-bold text-xs sm:text-sm flex items-center justify-center shrink-0 shadow-xs mt-0.5">
                                {{ $step['num'] }}
                            </span>

                            <!-- Teks Langkah -->
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm sm:text-base leading-snug">
                                    {{ $step['title'] }}
                                </h4>
                                <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                                    {{ $step['desc'] }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- ===============================================================
             KARTU 2 (KANAN): ALUR PEMBELI (TEMA HIJAU GELAP / GRADIENT)
        =============================================================== -->
            <div class="rounded-3xl bg-gradient-to-br from-[#064E3B] via-[#0B5D46] to-[#136F56] p-6 sm:p-10 shadow-xl shadow-emerald-950/15 text-white flex flex-col justify-between">
                <div>
                    <!-- Judul Kartu + Ikon -->
                    <div class="flex items-center gap-3 mb-8 sm:mb-9">
                        <div class="w-10 h-10 rounded-xl bg-white/15 text-[#9EE870] flex items-center justify-center shrink-0 backdrop-blur-xs">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49A1.003 1.003 0 0 0 20 4H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z" />
                            </svg>
                        </div>
                        <h3 class="font-sans font-extrabold text-xl sm:text-2xl text-white">
                            Alur Pembeli
                        </h3>
                    </div>

                    <!-- Vertical Stepper Pembeli -->
                    @php
                    $pembeliSteps = [
                    [
                    'num' => '1',
                    'title' => 'Daftar Akun',
                    'desc' => 'Pembeli melakukan registrasi akun dan melengkapi alamat tujuan pengiriman.',
                    'badge_bg' => 'bg-[#52B788] text-slate-950'
                    ],
                    [
                    'num' => '2',
                    'title' => 'Pilih Produk',
                    'desc' => 'Pembeli memilih komoditas sayur, buah, atau beras segar langsung dari katalog petani.',
                    'badge_bg' => 'bg-[#74C69D] text-slate-950'
                    ],
                    [
                    'num' => '3',
                    'title' => 'Pesanan Dikirim',
                    'desc' => 'Setelah diverifikasi, hasil panen dikemas segar dan dikirim menuju alamat pembeli.',
                    'badge_bg' => 'bg-[#95D5B2] text-slate-950'
                    ],
                    [
                    'num' => '4',
                    'title' => 'Pesanan Diterima',
                    'desc' => 'Pembeli menerima hasil panen berkualitas di lokasi tujuan dan menyelesaikan pesanan.',
                    'badge_bg' => 'bg-[#9EE870] text-[#064E3B]'
                    ],
                    ];
                    @endphp

                    <div class="relative space-y-7">
                        @foreach($pembeliSteps as $step)
                        <div class="relative flex items-start gap-4 sm:gap-5">
                            <!-- Garis Penghubung Vertikal -->
                            @if(!$loop->last)
                            <div class="absolute left-4 top-8 -bottom-7 w-[2px] bg-white/20"></div>
                            @endif

                            <!-- Bulatan Nomor -->
                            <span class="relative z-10 w-8 h-8 rounded-full {{ $step['badge_bg'] }} font-sans font-bold text-xs sm:text-sm flex items-center justify-center shrink-0 shadow-xs mt-0.5">
                                {{ $step['num'] }}
                            </span>

                            <!-- Teks Langkah -->
                            <div>
                                <h4 class="font-bold text-white text-sm sm:text-base leading-snug">
                                    {{ $step['title'] }}
                                </h4>
                                <p class="text-xs sm:text-sm text-white/85 mt-1 leading-relaxed">
                                    {{ $step['desc'] }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </section>



    <!-- =======================================================================
         9. CERITA PETANI / TESTIMONI (HANYA TAMPIL JIKA ADA DATA NYATA)
    ======================================================================= -->
    @if(isset($testimonials) && count($testimonials) > 0)
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Kisah Nyata</span>
            <h2 class="font-serif font-extrabold text-2xl sm:text-3xl text-slate-900 mt-1">Cerita Petani & Pembeli</h2>
            <p class="text-sm text-slate-500 mt-2">Pengalaman langsung para pengguna yang telah bertransaksi melalui TaniMaju.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($testimonials as $testi)
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
                <p class="text-sm text-slate-700 italic leading-relaxed">"{{ $testi->pesan }}"</p>
                <div class="flex items-center gap-3 mt-6 pt-4 border-t border-slate-100">
                    <img src="{{ $testi->foto }}" alt="{{ $testi->nama }}" class="w-11 h-11 rounded-full object-cover bg-slate-100">
                    <div>
                        <h4 class="font-bold text-slate-900 text-sm">{{ $testi->nama }}</h4>
                        <p class="text-xs text-slate-500">{{ $testi->peran }} • {{ $testi->lokasi }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- =======================================================================
         10. FAQ (PERTANYAAN UMUM)
    ======================================================================= -->
    <section id="faq" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Pusat Informasi</span>
            <h2 class="font-serif font-extrabold text-2xl sm:text-3xl text-slate-900 mt-1">Pertanyaan Umum (FAQ)</h2>
            <p class="text-sm text-slate-500 mt-2">Jawaban atas pertanyaan yang paling sering diajukan seputar TaniMaju.</p>
        </div>

        @php
        $faqs = [
        [
        'q' => 'Apa itu TaniMaju?',
        'a' => 'TaniMaju adalah platform e-commerce pertanian yang menghubungkan petani lokal secara langsung dengan pembeli, didukung oleh pendamping lapangan dan distributor terorganisir.'
        ],
        [
        'q' => 'Siapa saja yang bisa bergabung?',
        'a' => 'Siapa saja dapat bergabung sesuai perannya, mulai dari petani/kelompok tani, pembeli individu maupun pelaku usaha, pendamping pertanian, hingga mitra distributor.'
        ],
        [
        'q' => 'Bagaimana cara menjual hasil panen?',
        'a' => 'Daftarkan akun sebagai Petani, lengkapi profil lahan/komoditas, lalu unggah produk hasil panen beserta foto, stok dalam kilogram, dan harga per kilogram.'
        ],
        [
        'q' => 'Bagaimana cara melakukan pemesanan?',
        'a' => 'Daftar atau masuk sebagai Pembeli, pilih hasil pertanian yang diinginkan di halaman katalog, tentukan jumlah kilogram yang dibutuhkan, lalu selesaikan checkout.'
        ],
        [
        'q' => 'Bagaimana sistem pengiriman bekerja?',
        'a' => 'Setelah pesanan dikonfirmasi, distributor akan menjadwalkan pengambilan hasil panen langsung dari lokasi petani dan mengantarkannya ke alamat tujuan pembeli.'
        ],
        [
        'q' => 'Apakah petani mendapatkan pendampingan?',
        'a' => 'Ya. TaniMaju menyediakan peran Pendamping untuk membantu petani dalam pencatatan stok hasil panen, standarisasi pengemasan, serta penggunaan fitur digital di platform.'
        ],
        ];
        @endphp

        <div class="space-y-3">
            @foreach($faqs as $faq)
            <details class="group rounded-2xl bg-slate-50 border border-slate-200/80 p-5 open:bg-white open:shadow-sm transition">
                <summary class="flex items-center justify-between cursor-pointer list-none font-bold text-slate-900 text-sm sm:text-base">
                    <span>{{ $faq['q'] }}</span>
                    <span class="w-7 h-7 rounded-full bg-white border border-slate-200 text-tani-dark flex items-center justify-center shrink-0 ml-4 group-open:rotate-180 transition-transform">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <p class="text-sm text-slate-600 mt-3 leading-relaxed border-t border-slate-100 pt-3">
                    {{ $faq['a'] }}
                </p>
            </details>
            @endforeach
        </div>
    </section>

    <!-- =======================================================================
     6. CTA BANNER (AJAKAN BERGABUNG - RESPONSIVE DI SEMUA DEVICE)
======================================================================= -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        <div class="relative rounded-3xl sm:rounded-[2rem] overflow-hidden bg-gradient-to-r from-[#0A5C36] via-[#136F47] to-[#238756] min-h-[250px] sm:min-h-[300px] lg:min-h-[340px] flex items-center px-6 py-9 sm:px-12 sm:py-12 lg:px-16 shadow-lg">

            <!-- Dekorasi Daun Halus di Sisi Kanan Belakang Petani -->
            <svg class="hidden sm:block absolute -right-6 -bottom-6 w-64 h-64 lg:w-80 lg:h-80 text-[#9EE870]/15 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                <path d="M17 8C8 10 5.9 16.17 3.82 21.34L5.71 22L6.66 19.7C7.14 19.87 7.64 20 8 20C19 20 22 3 22 3C21 5 14 5.25 9 6.25C4 7.25 2 11.5 2 13.5C2 15.5 3.75 17.25 3.75 17.25C7 8 17 8 17 8Z" />
            </svg>

            <!-- KONTEN KIRI: Judul, Subjudul & Tombol Putih Pill -->
            <div class="relative z-20 w-7/12 sm:w-7/12 lg:w-[90%] space-y-3 sm:space-y-4 text-left">
                <h2 class="font-serif font-extrabold text-white text-xl min-[375px]:text-2xl sm:text-4xl lg:text-[3rem] leading-[1.15] tracking-tight">
                    Bergabung Bersama TaniMaju!
                </h2>

                <p class="hidden lg:flex text-white/90 font-normal text-xs sm:text-base lg:text-xl leading-relaxed max-w-3xl">
                    jangkau pasar yang lebih luas, temukan hasil panen berkualitas, dan nikmati kemudahan transaksi pertanian secara digital.
                </p>

                <div class="pt-2 sm:pt-3">
                    <a href="{{ Route::has('register') ? route('register') : url('/register') }}"
                        class="inline-flex items-center justify-center gap-2.5 sm:gap-3 bg-white hover:bg-[#F3FAF0] text-[#085A32] font-bold text-xs sm:text-xl px-5 py-2.5 sm:px-10 sm:py-4 rounded-full shadow-md hover:shadow-xl hover:-translate-y-0.5 transition-all group">
                        <span class="whitespace-nowrap">Daftar Sekarang</span>
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- FOTO PETANI DI KANAN BAWAH (Menempel di Bawah Banner) -->
            <div class="absolute bottom-0 -right-0 sm:right-4 lg:right-10 z-10 flex justify-end pointer-events-none">
                <img
                    src="{{ asset('images/farmer.png') }}"
                    alt="Petani TaniMaju"
                    class="h-[205px] min-[375px]:h-[230px] sm:h-[290px] lg:h-[325px] w-auto object-contain object-bottom drop-shadow-xl">
            </div>

        </div>
    </section>

    <!-- =======================================================================
         12. FOOTER
    ======================================================================= -->
    <footer class="bg-slate-950 text-slate-300 pt-14 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-10 border-b border-slate-800">
                <!-- Kolom 1: Logo & Deskripsi -->
                <div class="space-y-4">
                    <a href="#beranda" class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-tani-lime text-tani-dark flex items-center justify-center font-serif font-extrabold text-lg">
                            T
                        </div>
                        <span class="font-serif font-extrabold text-xl text-white tracking-tight">TaniMaju</span>
                    </a>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Platform e-commerce hasil pertanian yang menghubungkan petani lokal, pendamping, distributor, dan pembeli dalam satu rantai pasok yang transparan.
                    </p>
                </div>

                <!-- Kolom 2: Navigasi Website -->
                <div>
                    <h4 class="font-bold text-white text-sm uppercase tracking-wider mb-4">Navigasi</h4>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li><a href="#beranda" class="hover:text-tani-lime transition">Beranda</a></li>
                        <li><a href="#tentang-kami" class="hover:text-tani-lime transition">Tentang Kami</a></li>
                        <li><a href="#cara-kerja" class="hover:text-tani-lime transition">Cara Kerja</a></li>
                        <li><a href="#produk-pertanian" class="hover:text-tani-lime transition">Produk Pertanian</a></li>
                        <li><a href="#fitur" class="hover:text-tani-lime transition">Fitur Pengguna</a></li>
                        <li><a href="#faq" class="hover:text-tani-lime transition">FAQ</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Informasi Kontak -->
                <div>
                    <h4 class="font-bold text-white text-sm uppercase tracking-wider mb-4">Kontak Kami</h4>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li>Email: halo@tanimaju.id</li>
                        <li>Telepon / WhatsApp: +62 812-3456-7890</li>
                        <li>Alamat: Jawa Barat, Indonesia</li>
                    </ul>
                </div>

                <!-- Kolom 4: Media Sosial & Legal -->
                <div>
                    <h4 class="font-bold text-white text-sm uppercase tracking-wider mb-4">Ikuti Kami</h4>
                    <div class="flex items-center gap-3 mb-6">
                        <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-tani-lime hover:text-tani-dark flex items-center justify-center transition text-xs font-bold">IG</a>
                        <a href="#" aria-label="Facebook" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-tani-lime hover:text-tani-dark flex items-center justify-center transition text-xs font-bold">FB</a>
                        <a href="#" aria-label="YouTube" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-tani-lime hover:text-tani-dark flex items-center justify-center transition text-xs font-bold">YT</a>
                    </div>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="#" class="hover:text-white transition">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-white transition">Syarat dan Ketentuan</a></li>
                    </ul>
                </div>
            </div>

            <!-- Copyright -->
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} TaniMaju. Hak Cipta Dilindungi Undang-Undang.</p>
                <p>Memberdayakan Petani Lokal Indonesia.</p>
            </div>
        </div>
    </footer>
    <!-- =======================================================================
3. SCRIPT TOGGLE MOBILE MENU
======================================================================= -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const menuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const iconOpen = document.getElementById('icon-open');
            const iconClose = document.getElementById('icon-close');
            const mobileLinks = document.querySelectorAll('.mobile-link');

            function toggleMenu() {
                mobileMenu.classList.toggle('hidden');
                iconOpen.classList.toggle('hidden');
                iconClose.classList.toggle('hidden');
            }

            menuBtn.addEventListener('click', toggleMenu);

            // Otomatis tutup menu saat link diklik di HP
            mobileLinks.forEach(link => {
                link.addEventListener('click', () => {
                    if (!mobileMenu.classList.contains('hidden')) {
                        toggleMenu();
                    }
                });
            });
        });
    </script>
    <!-- Script Sinkronisasi Indikator Titik Saat Digeser di Mobile -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const carousel = document.getElementById('kategori-carousel');
            const dots = document.querySelectorAll('#kategori-dots .dot-item');

            if (carousel && dots.length) {
                carousel.addEventListener('scroll', () => {
                    const maxScroll = carousel.scrollWidth - carousel.clientWidth;
                    if (maxScroll <= 0) return;

                    const progress = carousel.scrollLeft / maxScroll;
                    const activeIndex = Math.min(dots.length - 1, Math.round(progress * (dots.length - 1)));

                    dots.forEach((dot, idx) => {
                        if (idx === activeIndex) {
                            dot.classList.remove('bg-slate-300');
                            dot.classList.add('bg-[#085A32]');
                        } else {
                            dot.classList.remove('bg-[#085A32]');
                            dot.classList.add('bg-slate-300');
                        }
                    });
                });
            }
        });
    </script>
</body>

</html>