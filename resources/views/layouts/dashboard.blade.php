<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard — TaniMaju')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'DM Sans', 'Plus Jakarta Sans', sans-serif;
        }

        h1,
        h2,
        h3,
        .font-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        @media print {

            .print\:hidden,
            nav,
            aside,
            header,
            footer {
                display: none !important;
            }

            * {
                box-shadow: none !important;
                text-shadow: none !important;
                transition: none !important;
                background-color: transparent !important;
            }

            body,
            .space-y-6 {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    @stack('styles')
</head>

<body class="bg-[#F6F8F6] text-[#111827] antialiased">

    @php
    // Default role untuk preview UI ('farmer', 'buyer', 'assistant', 'distributor', 'admin')
    $currentRole = $role ?? 'admin';

    $roleProfile = match ($currentRole) {
    'farmer' => ['name' => 'Pak Budi Santoso', 'label' => 'Petani', 'initial' => 'PB'],
    'buyer' => ['name' => 'CV Segar Makmur', 'label' => 'Pembeli', 'initial' => 'SM'],
    'assistant' => ['name' => 'Rina Kartika', 'label' => 'Pendamping Petani', 'initial' => 'RK'],
    'distributor' => ['name' => 'Logistik Tani Jaya', 'label' => 'Distributor', 'initial' => 'LT'],
    'admin' => ['name' => 'Admin TaniMaju', 'label' => 'Administrator', 'initial' => 'AD'],
    default => ['name' => 'Pengguna TaniMaju', 'label' => 'Pengguna', 'initial' => 'TM'],
    };
    @endphp

    <div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">

        {{-- OVERLAY MOBILE --}}
        <div
            x-show="sidebarOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-slate-900/30 backdrop-blur-xs z-40 lg:hidden"
            @click="sidebarOpen = false"
            style="display: none;">
        </div>

        {{-- SIDEBAR TERANG (SESUAI FOTO) --}}
        <aside
            class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200/80 transform transition-transform duration-300 lg:translate-x-0 flex flex-col justify-between"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

            <div class="flex-1 overflow-y-auto px-4 py-5">
                {{-- BRAND LOGO --}}
                <a href="#" class="flex items-center gap-3 px-2 mb-5">
                    <span class="w-9 h-9 rounded-xl bg-[#0D4A2E] text-white flex items-center justify-center shadow-xs">
                        <i data-lucide="sprout" class="w-5 h-5"></i>
                    </span>
                    <span class="font-heading text-lg font-extrabold tracking-tight text-[#0D4A2E]">
                        Tani<span class="font-semibold text-slate-800">Maju</span>
                    </span>
                </a>

                {{-- KARTU PROFIL DI SIDEBAR --}}
                <div class="flex items-center justify-between p-2.5 mb-5 rounded-xl bg-[#F4F7F5] border border-slate-200/60">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-lg bg-[#DCECE2] text-[#0D4A2E] flex items-center justify-center font-bold text-xs shrink-0">
                            {{ $roleProfile['initial'] }}
                        </div>
                        <div class="truncate">
                            <strong class="block text-xs font-bold text-slate-800 truncate">{{ $roleProfile['name'] }}</strong>
                            <span class="block text-[11px] text-slate-500 truncate">{{ $roleProfile['label'] }}</span>
                        </div>
                    </div>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0"></i>
                </div>

                {{-- CAPTION MENU UTAMA --}}
                <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">MENU UTAMA</div>

                {{-- MENU NAVIGASI BERDASARKAN ROLE --}}
                <nav class="space-y-1">

                    {{-- 1. ROLE PETANI --}}
                    @if($currentRole == 'farmer')
                    <a href="{{ route('petani.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'dashboard' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <span>Ringkasan</span>
                    </a>
                    <a href="{{ route('petani.profile') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'profile' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="map-pin" class="w-4 h-4"></i>
                        <span>Profil & info lahan</span>
                    </a>
                    <a href="{{ route('petani.harvests') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'harvests' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="wheat" class="w-4 h-4"></i>
                        <span>Hasil panen & stok</span>
                    </a>
                    <a href="{{ route('petani.orders') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'orders' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                        <span>Pesanan masuk</span>
                    </a>

                    <div class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400">KEUANGAN & BANTUAN</div>

                    <a href="{{ route('petani.sales') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'sales' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="wallet" class="w-4 h-4"></i>
                        <span>Riwayat penjualan</span>
                    </a>
                    <a href="{{ route('petani.assistance') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'assistance' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="life-buoy" class="w-4 h-4"></i>
                        <span>Bantuan pendamping</span>
                    </a>
                    @endif

                    {{-- 2. ROLE PEMBELI --}}
                    @if($currentRole == 'buyer')
                    <a href="{{ route('pembeli.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'catalog' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="store" class="w-4 h-4"></i>
                        <span>Katalog hasil tani</span>
                    </a>
                    <a href="{{ route('pembeli.overview') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'dashboard' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <span>Ringkasan</span>
                    </a>
                    <a href="{{ route('pembeli.farmers') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'farmers' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="users" class="w-4 h-4"></i>
                        <span>Direktori petani</span>
                    </a>

                    <div class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400">TRANSAKSI</div>

                    <a href="{{ route('pembeli.orders') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'orders' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="truck" class="w-4 h-4"></i>
                        <span>Pesanan & pengiriman</span>
                    </a>
                    <a href="{{ route('pembeli.reviews') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'reviews' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="message-circle-warning" class="w-4 h-4"></i>
                        <span>Ulasan & komplain</span>
                    </a>
                    @endif

                    {{-- 3. ROLE PENDAMPING PETANI --}}
                    @if($currentRole == 'assistant')
                    <a href="{{ route('pendamping.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'dashboard' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <span>Ringkasan</span>
                    </a>
                    <a href="{{ route('pendamping.farmers') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'farmers' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                        <span>Petani binaan & akun</span>
                    </a>
                    <a href="{{ route('pendamping.harvests') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'harvests' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="package-plus" class="w-4 h-4"></i>
                        <span>Kelola panen & stok</span>
                    </a>

                    <div class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400">PENDAMPINGAN</div>

                    <a href="{{ route('pendamping.orders') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'orders' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="handshake" class="w-4 h-4"></i>
                        <span>Dampingi transaksi</span>
                    </a>
                    <a href="{{ route('pendamping.logs') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'logs' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="history" class="w-4 h-4"></i>
                        <span>Log perubahan data</span>
                    </a>
                    @endif

                    {{-- 4. ROLE DISTRIBUTOR --}}
                    @if($currentRole == 'distributor')
                    <a href="{{ route('distributor.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'dashboard' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <span>Ringkasan</span>
                    </a>
                    <a href="{{ route('distributor.pickups') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'pickups' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="calendar-clock" class="w-4 h-4"></i>
                        <span>Jadwal & titik kumpul</span>
                    </a>
                    <a href="{{ route('distributor.shipments') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'shipments' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="truck" class="w-4 h-4"></i>
                        <span>Pengiriman & bukti</span>
                    </a>
                    <a href="{{ route('distributor.costs') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'costs' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="receipt" class="w-4 h-4"></i>
                        <span>Biaya distribusi</span>
                    </a>
                    @endif

                    {{-- 5. ROLE ADMINISTRATOR (PERSIS SEPERTI FOTO) --}}
                    @if($currentRole == 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'overview' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <span>Ringkasan</span>
                    </a>

                    <a href="{{ route('admin.users.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'users' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <div class="flex items-center gap-3">
                            <i data-lucide="users" class="w-4 h-4 shrink-0"></i>
                            <span class="leading-tight">Manajemen pengguna</span>
                        </div>
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-[#DCECE2] text-[#0D4A2E]">12</span>
                    </a>

                    <a href="{{ route('admin.farmers') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'farmers' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="wheat" class="w-4 h-4"></i>
                        <span>Data petani</span>
                    </a>

                    <a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'products' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="package" class="w-4 h-4"></i>
                        <span>Kategori & produk</span>
                    </a>

                    <a href="{{ route('admin.orders') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'orders' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                        <span>Pesanan & transaksi</span>
                    </a>

                    <div class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400">PENGAWASAN</div>

                    <a href="{{ route('admin.complaints') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'complaints' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="message-circle-warning" class="w-4 h-4"></i>
                        <span>Pengaduan</span>
                    </a>

                    <a href="{{ route('admin.reports') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ ($active ?? '') == 'reports' ? 'bg-[#E6F2EC] text-[#0D4A2E] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i data-lucide="chart-no-axes-combined" class="w-4 h-4"></i>
                        <span>Laporan & statistik</span>
                    </a>

                    @endif

                </nav>
            </div>

            {{-- FOOTER SIDEBAR --}}
            <div class="p-4 border-t border-slate-100">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium text-slate-500 hover:bg-rose-50 hover:text-rose-600 transition cursor-pointer">
                        <i data-lucide="log-out" class="w-4 h-4 text-rose-500"></i>
                        <span>Keluar</span>
                    </button>
                </form>
                <div class="text-[11px] text-slate-400 px-3 mt-2">&copy; {{ date('Y') }} TaniMaju</div>
            </div>
        </aside>

        {{-- MAIN AREA KANAN --}}
        <div class="flex-1 flex flex-col overflow-hidden">

            {{-- TOP NAVBAR (SESUAI FOTO) --}}
            <header class="bg-white border-b border-slate-200/70">
                <div class="flex justify-between items-center h-20 px-6 sm:px-8">

                    <div class="flex items-center gap-4">
                        <button
                            @click="sidebarOpen = true"
                            class="lg:hidden text-slate-600 hover:text-slate-900 focus:outline-none">
                            <i data-lucide="menu" class="w-6 h-6"></i>
                        </button>

                        <div>
                            <div class="text-xs text-slate-400 font-medium">
                                TaniMaju <span class="mx-1">/</span> <span class="text-slate-500">{{ $roleProfile['label'] }}</span>
                            </div>
                            <h1 class="font-heading font-bold text-lg sm:text-xl text-slate-900 tracking-tight mt-0.5">
                                @yield('header_title', 'Dashboard')
                            </h1>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        {{-- Chip Tanggal --}}
                        <div class="hidden md:flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-200/80 bg-white text-xs font-medium text-slate-600">
                            <i data-lucide="calendar-days" class="w-4 h-4 text-slate-400"></i>
                            <span>{{ now()->translatedFormat('d M Y') }}</span>
                        </div>

                        {{-- Tombol Notifikasi --}}
                        <button type="button" class="relative w-10 h-10 rounded-xl border border-slate-200/80 bg-white hover:bg-slate-50 flex items-center justify-center text-slate-600 transition">
                            <i data-lucide="bell" class="w-4 h-4"></i>
                            <span class="absolute top-2.5 right-2.5 w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        </button>

                        {{-- Profil Dropdown --}}
                        <div x-data="{ open: false }" class="relative">
                            <button
                                @click="open = !open"
                                class="flex items-center gap-2.5 pl-1.5 pr-2 py-1 rounded-xl hover:bg-slate-50 transition focus:outline-none">

                                <div class="w-9 h-9 rounded-xl bg-[#0D4A2E] text-white flex items-center justify-center font-bold text-xs">
                                    {{ $roleProfile['initial'] }}
                                </div>

                                <div class="text-left hidden sm:block">
                                    <h4 class="font-bold text-xs text-slate-800 leading-tight">{{ $roleProfile['name'] }}</h4>
                                    <p class="text-[11px] text-slate-400">{{ $roleProfile['label'] }}</p>
                                </div>

                                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 hidden sm:block"></i>
                            </button>

                            <div
                                x-show="open"
                                @click.outside="open = false"
                                x-transition
                                class="absolute right-0 mt-2 bg-white rounded-xl shadow-lg border border-slate-100 w-48 overflow-hidden z-50"
                                style="display: none;">
                                <a href="#" class="flex items-center gap-2.5 px-4 py-3 text-sm text-slate-600 hover:bg-slate-50 hover:text-rose-600 transition">
                                    <i data-lucide="log-out" class="w-4 h-4 text-slate-400"></i>
                                    <span>Keluar</span>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </header>

            {{-- AREA KONTEN SCROLLABLE --}}
            <main class="flex-1 overflow-y-auto p-6 sm:p-8">

                {{-- Flash Messages --}}
                @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                    class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-emerald-500 hover:text-emerald-700"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
                @endif

                @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                    class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-rose-500 shrink-0"></i>
                        <span class="font-medium">{{ session('error') }}</span>
                    </div>
                    <button @click="show = false" class="text-rose-400 hover:text-rose-600"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
                @endif

                {{-- WELCOME / PAGE HEADER ROW (SESUAI FOTO) --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            @yield('eyebrow', 'RINGKASAN AKTIVITAS')
                        </p>
                        <h2 class="font-heading text-xl sm:text-2xl font-bold text-slate-900 mt-1">
                            @yield('welcome_title', 'Selamat datang kembali!')
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                            @yield('header_subtitle', 'Berikut ringkasan aktivitas terbaru Anda hari ini.')
                        </p>
                    </div>

                    @hasSection('header_action')
                    <div class="shrink-0">
                        @yield('header_action')
                    </div>
                    @endif
                </div>

                {{-- KONTEN UTAMA HALAMAN --}}
                @yield('content')

                {{-- FOOTER HALAMAN --}}
                <footer class="mt-10 pt-5 border-t border-slate-200/70 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-slate-400">
                    <span>&copy; {{ date('Y') }} TaniMaju. Menghubungkan panen dengan peluang.</span>
                    <span>Butuh bantuan? <a href="#" class="text-[#0D4A2E] font-semibold hover:underline">Hubungi support</a></span>
                </footer>

            </main>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>
    @stack('scripts')
</body>

</html>