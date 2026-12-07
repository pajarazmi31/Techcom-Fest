@extends('layouts.dashboard', ['role' => 'admin', 'active' => 'reports'])

@section('title', 'Laporan & Statistik — TaniMaju')
@section('header_title', 'Laporan & Statistik')
@section('welcome_title', 'Analitik performa & rekapitulasi komoditas.')
@section('header_subtitle', 'Evaluasi pertumbuhan GMV, volume tonase komoditas terjual, dan sentra produksi utama.')

@section('header_action')
    <a href="#" class="inline-flex items-center gap-2 bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl transition shadow-xs">
        <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
        <span>Unduh rekap</span>
    </a>
@endsection

@section('content')
{{-- 4 KARTU STATISTIK --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                <i data-lucide="banknote" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">+21.6%</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">GMV Kuartal IV 2026</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">Rp 1,42 M</div>
        <div class="text-[11px] text-slate-400 mt-1">Gross Merchandise Value</div>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                <i data-lucide="scale" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">+15.8%</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Volume Komoditas Terjual</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">68,4 Ton</div>
        <div class="text-[11px] text-slate-400 mt-1">Beras, sayuran, dan buah</div>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                <i data-lucide="receipt" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">+4.2%</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Rata-rata Nilai Order</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">Rp 577 Rb</div>
        <div class="text-[11px] text-slate-400 mt-1">Per transaksi berhasil</div>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                <i data-lucide="map-pin" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">Tertinggi</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Sentra Produksi Utama</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">Kawali</div>
        <div class="text-[11px] text-slate-400 mt-1">Menyumbang 34% total pasokan</div>
    </div>
</div>

{{-- GRID GRAFIK BATANG & KOMODITAS TERLARIS --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <!-- Grafik Perbandingan Pendapatan & Volume -->
    <div class="lg:col-span-2 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
            <div>
                <h3 class="font-heading text-base font-bold text-slate-900">Statistik Transaksi Bulanan (2026)</h3>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Perbandingan nilai transaksi dalam jutaan rupiah (Semester II)</p>
            </div>
            <select class="px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm bg-white text-slate-700 font-medium cursor-pointer focus:outline-none focus:border-[#0D4A2E]">
                <option>Jul – Des 2026</option>
                <option>Jan – Jun 2026</option>
            </select>
        </div>
        <div class="relative h-[260px] w-full">
            <canvas id="revenueBarChart"></canvas>
        </div>
    </div>

    <!-- Komoditas Terlaris -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
        <h3 class="font-heading text-base font-bold text-slate-900">Komoditas Terlaris</h3>
        <p class="text-xs sm:text-sm text-slate-500 mt-0.5 mb-5">Kontribusi berdasarkan volume tonase</p>

        <div class="space-y-4">
            <div>
                <div class="flex justify-between text-xs sm:text-sm mb-1.5">
                    <span class="font-semibold text-slate-900">Beras Pandan Wangi</span>
                    <span class="text-[#0D4A2E] font-bold">44% (30,1 Ton)</span>
                </div>
                <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-[#0D4A2E] rounded-full" style="width: 44%"></div>
                </div>
            </div>

            <div>
                <div class="flex justify-between text-xs sm:text-sm mb-1.5">
                    <span class="font-semibold text-slate-900">Cabai Rawit & Merah</span>
                    <span class="text-[#0D4A2E] font-bold">26% (17,8 Ton)</span>
                </div>
                <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-emerald-500 rounded-full" style="width: 26%"></div>
                </div>
            </div>

            <div>
                <div class="flex justify-between text-xs sm:text-sm mb-1.5">
                    <span class="font-semibold text-slate-900">Sayuran Hortikultura</span>
                    <span class="text-[#0D4A2E] font-bold">19% (13,0 Ton)</span>
                </div>
                <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-emerald-400 rounded-full" style="width: 19%"></div>
                </div>
            </div>

            <div>
                <div class="flex justify-between text-xs sm:text-sm mb-1.5">
                    <span class="font-semibold text-slate-900">Buah & Rempah</span>
                    <span class="text-[#0D4A2E] font-bold">11% (7,5 Ton)</span>
                </div>
                <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-emerald-300 rounded-full" style="width: 11%"></div>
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
    const ctx = document.getElementById('revenueBarChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jul 2026', 'Agu 2026', 'Sep 2026', 'Okt 2026', 'Nov 2026', 'Des 2026'],
            datasets: [{
                label: 'Nilai Transaksi (Juta Rp)',
                data: [165, 198, 240, 310, 399, 486],
                backgroundColor: '#0D4A2E',
                borderRadius: 8,
                barThickness: 32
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