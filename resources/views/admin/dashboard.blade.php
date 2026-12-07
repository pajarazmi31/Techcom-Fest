@extends('layouts.dashboard', ['role' => 'admin', 'active' => 'overview'])

@section('title', 'Ringkasan — TaniMaju')
@section('header_title', 'Ringkasan')
@section('welcome_title', 'Selamat datang kembali, Admin!')
@section('header_subtitle', 'Pantau performa ekosistem TaniMaju, pertumbuhan transaksi, dan laporan pengaduan hari ini.')

@section('content')
{{-- 4 KARTU STATISTIK --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    {{-- 1. Jumlah Pengguna (Petani & Pembeli) --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                <i data-lucide="users" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">+18.2%</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Jumlah pengguna</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">1.060</div>
        <div class="text-[11px] text-slate-400 mt-1">Petani & pembeli</div>
    </div>

    {{-- 2. Jumlah Pegawai (Distributor & Pendamping) --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                <i data-lucide="briefcase" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">+12.4%</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Jumlah pegawai</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">128</div>
        <div class="text-[11px] text-slate-400 mt-1">Distributor & pendamping</div>
    </div>

    {{-- 3. Transaksi Bulan Ini --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                <i data-lucide="shopping-cart" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">+21.6%</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Transaksi bulan ini</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">842</div>
        <div class="text-[11px] text-slate-400 mt-1">Seluruh pesanan</div>
    </div>

    {{-- 4. Pengaduan --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-rose-50 text-rose-700 flex items-center justify-center">
                <i data-lucide="message-square-warning" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800">Perlu ditinjau</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Pengaduan masuk</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">9 laporan</div>
        <div class="text-[11px] text-slate-400 mt-1">Keluhan transaksi & layanan</div>
    </div>
</div>

{{-- GRID GRAFIK & SIDEBAR KANAN --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    {{-- Kiri (2 Kolom): Grafik Pertumbuhan Transaksi --}}
    <div class="lg:col-span-2 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs flex flex-col justify-between">
        <div class="flex flex-wrap justify-between items-start gap-4 mb-4">
            <div>
                <h3 class="font-heading text-base font-bold text-slate-900">Pertumbuhan transaksi</h3>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Aktivitas transaksi seluruh platform</p>
                <div class="flex items-baseline gap-2 mt-4">
                    <span class="font-heading text-2xl sm:text-3xl font-extrabold text-slate-900">842 transaksi</span>
                    <span class="text-xs font-bold text-emerald-600">↗ 21,6%</span>
                </div>
                <p class="text-xs text-slate-400 mt-1">Volume transaksi pada November 2026</p>
            </div>
            <select class="px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm bg-white text-slate-700 font-medium cursor-pointer focus:outline-none focus:border-[#0D4A2E]">
                <option>7 hari terakhir</option>
                <option selected>30 hari terakhir</option>
            </select>
        </div>
        <div class="relative h-[300px] w-full mt-2">
            <canvas id="overviewTransactionChart"></canvas>
        </div>
    </div>

    {{-- Kanan (1 Kolom): Highlight Pengaduan & Komposisi (Pengguna + Pegawai) --}}
    <div class="flex flex-col gap-5">

        {{-- Card 1: Komposisi Pengguna (Petani & Pembeli) --}}
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
            <div class="mb-4">
                <h3 class="font-heading text-base font-bold text-slate-900">Komposisi pengguna</h3>
                <p class="text-xs text-slate-500 mt-0.5">Petani dan pembeli terdaftar</p>
            </div>

            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center shrink-0">
                        <i data-lucide="sprout" class="w-4 h-4"></i>
                    </span>
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between text-xs mb-1">
                            <strong class="text-slate-800">Petani</strong>
                            <span class="text-slate-400">60.5%</span>
                        </div>
                        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#0D4A2E] rounded-full" style="width: 60.5%"></div>
                        </div>
                    </div>
                    <b class="text-xs font-bold text-slate-900">642</b>
                </div>

                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center shrink-0">
                        <i data-lucide="shopping-basket" class="w-4 h-4"></i>
                    </span>
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between text-xs mb-1">
                            <strong class="text-slate-800">Pembeli</strong>
                            <span class="text-slate-400">39.5%</span>
                        </div>
                        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#0D4A2E] rounded-full" style="width: 39.5%"></div>
                        </div>
                    </div>
                    <b class="text-xs font-bold text-slate-900">418</b>
                </div>
            </div>
        </div>

{{-- Card 2: Komposisi Pegawai (Distributor, Pendamping, & Admin) --}}
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
            <div class="mb-4">
                <h3 class="font-heading text-base font-bold text-slate-900">Komposisi pegawai</h3>
                <p class="text-xs text-slate-500 mt-0.5">Distributor, pendamping, dan admin</p>
            </div>

            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center shrink-0">
                        <i data-lucide="truck" class="w-4 h-4"></i>
                    </span>
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between text-xs mb-1">
                            <strong class="text-slate-800">Distributor</strong>
                            <span class="text-slate-400">72.7%</span>
                        </div>
                        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#0D4A2E] rounded-full" style="width: 72.7%"></div>
                        </div>
                    </div>
                    <b class="text-xs font-bold text-slate-900">96</b>
                </div>

                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center shrink-0">
                        <i data-lucide="user-check" class="w-4 h-4"></i>
                    </span>
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between text-xs mb-1">
                            <strong class="text-slate-800">Pendamping</strong>
                            <span class="text-slate-400">24.3%</span>
                        </div>
                        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#0D4A2E] rounded-full" style="width: 24.3%"></div>
                        </div>
                    </div>
                    <b class="text-xs font-bold text-slate-900">32</b>
                </div>

                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center shrink-0">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                    </span>
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between text-xs mb-1">
                            <strong class="text-slate-800">Admin</strong>
                            <span class="text-slate-400">3%</span>
                        </div>
                        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#0D4A2E] rounded-full" style="width: 3%"></div>
                        </div>
                    </div>
                    <b class="text-xs font-bold text-slate-900">4</b>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('overviewTransactionChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(13, 74, 46, 0.18)');
    gradient.addColorStop(1, 'rgba(13, 74, 46, 0.0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['1 Nov', '5 Nov', '9 Nov', '13 Nov', '17 Nov', '21 Nov', '25 Nov', '29 Nov'],
            datasets: [{
                label: 'Transaksi',
                data: [20, 27, 24, 35, 32, 44, 41, 58],
                borderColor: '#0D4A2E',
                backgroundColor: gradient,
                borderWidth: 2.5,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#0D4A2E',
                pointBorderWidth: 2,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#6b7280', font: { size: 12 } } },
                y: { beginAtZero: true, border: { display: false }, grid: { color: '#f3f4f6' }, ticks: { color: '#6b7280', font: { size: 12 } } }
            }
        }
    });
});
</script>
@endpush