@extends('layouts.dashboard', ['role' => 'admin', 'active' => 'users'])

@section('title', 'Manajemen Pengguna — TaniMaju')
@section('header_title', 'Manajemen Pengguna')
@section('welcome_title', 'Kelola seluruh akun pengguna platform.')
@section('header_subtitle', 'Pantau akun petani, pembeli, distributor, dan pendamping lapangan.')

@section('header_action')
    <a href="#" class="inline-flex items-center gap-2 bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl transition shadow-xs">
        <i data-lucide="user-plus" class="w-4 h-4"></i>
        <span>Tambah pengguna</span>
    </a>
@endsection

@section('content')
{{-- 5 KARTU STATISTIK DENGAN TOMBOL LIHAT DAFTAR --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 mb-6">
    <!-- 1. Total Akun -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-2xs flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-3">
                <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                    <i data-lucide="users" class="w-4 h-4"></i>
                </span>
                <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">+18.2%</span>
            </div>
            <div class="text-xs text-slate-500 font-medium">Total Akun Terdaftar</div>
            <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">1.284</div>
            <div class="text-[11px] text-slate-400 mt-1">Semua peran aktif</div>
        </div>
        <a href="{{ route('admin.users.list', 'semua') }}" class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-[#0D4A2E] hover:text-[#093621] group">
            <span>Lihat semua akun</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5"></i>
        </a>
    </div>

    <!-- 2. Akun Petani -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-2xs flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-3">
                <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                    <i data-lucide="sprout" class="w-4 h-4"></i>
                </span>
                <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">+8.4%</span>
            </div>
            <div class="text-xs text-slate-500 font-medium">Akun Petani</div>
            <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">412</div>
            <div class="text-[11px] text-slate-400 mt-1">Terverifikasi lahan</div>
        </div>
        <a href="{{ route('admin.users.list', 'petani') }}" class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-[#0D4A2E] hover:text-[#093621] group">
            <span>Lihat daftar petani</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5"></i>
        </a>
    </div>

    <!-- 3. Akun Pembeli -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-2xs flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-3">
                <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                    <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                </span>
                <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">+26.3%</span>
            </div>
            <div class="text-xs text-slate-500 font-medium">Akun Pembeli</div>
            <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">710</div>
            <div class="text-[11px] text-slate-400 mt-1">Konsumen & B2B</div>
        </div>
        <a href="{{ route('admin.users.list', 'pembeli') }}" class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-[#0D4A2E] hover:text-[#093621] group">
            <span>Lihat daftar pembeli</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5"></i>
        </a>
    </div>

    <!-- 4. Akun Distributor -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-2xs flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-3">
                <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                    <i data-lucide="truck" class="w-4 h-4"></i>
                </span>
                <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">+14.5%</span>
            </div>
            <div class="text-xs text-slate-500 font-medium">Akun Distributor</div>
            <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">135</div>
            <div class="text-[11px] text-slate-400 mt-1">Mitra logistik & grosir</div>
        </div>
        <a href="{{ route('admin.users.list', 'distributor') }}" class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-[#0D4A2E] hover:text-[#093621] group">
            <span>Lihat daftar distributor</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5"></i>
        </a>
    </div>

    <!-- 5. Pendamping -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-2xs flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-3">
                <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                    <i data-lucide="user-check" class="w-4 h-4"></i>
                </span>
                <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">Stabil</span>
            </div>
            <div class="text-xs text-slate-500 font-medium">Pendamping</div>
            <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">27</div>
            <div class="text-[11px] text-slate-400 mt-1">Tersebar di 14 Kecamatan</div>
        </div>
        <a href="{{ route('admin.users.list', 'pendamping') }}" class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-[#0D4A2E] hover:text-[#093621] group">
            <span>Lihat daftar pendamping</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5"></i>
        </a>
    </div>
</div>

{{-- KARTU GRAFIK PERTUMBUHAN AKUN --}}
<div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
    <div class="flex flex-wrap justify-between items-start gap-4 mb-5">
        <div>
            <h3 class="font-heading text-base font-bold text-slate-900">Pertumbuhan Pembuatan Akun</h3>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Tren registrasi pengguna baru berdasarkan peran di TaniMaju</p>
            
            <div class="flex items-baseline gap-2 mt-4">
                <span id="totalNewAccounts" class="font-heading text-2xl sm:text-3xl font-extrabold text-slate-900">184 akun baru</span>
                <span class="text-xs font-bold text-emerald-600">↗ +18,2%</span>
            </div>
            <p class="text-xs text-slate-400 mt-1">Volume pendaftaran pada periode terpilih</p>
        </div>

        <div class="flex gap-2.5 items-center">
            <select id="roleChartFilter" class="px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm bg-white text-slate-700 font-medium cursor-pointer focus:outline-none focus:border-[#0D4A2E]">
                <option value="all">Semua Role</option>
                <option value="petani">Petani</option>
                <option value="pembeli">Pembeli</option>
                <option value="distributor">Distributor</option>
                <option value="pendamping">Pendamping</option>
            </select>
            <select id="periodChartFilter" class="px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm bg-white text-slate-700 font-medium cursor-pointer focus:outline-none focus:border-[#0D4A2E]">
                <option value="7d">7 hari terakhir</option>
                <option value="30d" selected>30 hari terakhir</option>
                <option value="6m">6 bulan terakhir</option>
            </select>
        </div>
    </div>

    <div class="relative h-[300px] w-full">
        <canvas id="accountGrowthChart"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('accountGrowthChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(13, 74, 46, 0.18)');
    gradient.addColorStop(1, 'rgba(13, 74, 46, 0.0)');

    const chartDataSets = {
        '7d': {
            labels: ['25 Nov', '26 Nov', '27 Nov', '28 Nov', '29 Nov', '30 Nov', '01 Des'],
            all: [14, 19, 17, 25, 22, 31, 36],
            petani: [5, 7, 6, 9, 8, 11, 13],
            pembeli: [7, 9, 8, 12, 11, 15, 18],
            distributor: [2, 2, 3, 3, 2, 4, 4],
            pendamping: [0, 1, 0, 1, 1, 1, 1]
        },
        '30d': {
            labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
            all: [34, 42, 51, 57],
            petani: [12, 15, 18, 21],
            pembeli: [18, 22, 26, 29],
            distributor: [3, 4, 5, 5],
            pendamping: [1, 1, 2, 2]
        },
        '6m': {
            labels: ['Jul 2026', 'Agu 2026', 'Sep 2026', 'Okt 2026', 'Nov 2026', 'Des 2026'],
            all: [110, 145, 190, 235, 290, 314],
            petani: [38, 48, 62, 78, 92, 94],
            pembeli: [58, 79, 105, 130, 165, 173],
            distributor: [11, 14, 18, 22, 27, 43],
            pendamping: [3, 4, 5, 5, 6, 4]
        }
    };

    const accountChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartDataSets['30d'].labels,
            datasets: [{
                label: 'Akun Baru',
                data: chartDataSets['30d'].all,
                borderColor: '#0D4A2E',
                backgroundColor: gradient,
                borderWidth: 2.5,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#0D4A2E',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#111827',
                    padding: 10,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return ' ' + context.parsed.y + ' akun terdaftar';
                        }
                    }
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#6b7280', font: { size: 12 } } },
                y: { beginAtZero: true, border: { display: false }, grid: { color: '#f3f4f6' }, ticks: { color: '#6b7280', font: { size: 12 } } }
            }
        }
    });

    const roleFilter = document.getElementById('roleChartFilter');
    const periodFilter = document.getElementById('periodChartFilter');
    const totalLabel = document.getElementById('totalNewAccounts');

    function updateChart() {
        const period = periodFilter.value;
        const role = roleFilter.value;
        const selectedData = chartDataSets[period][role];

        accountChart.data.labels = chartDataSets[period].labels;
        accountChart.data.datasets[0].data = selectedData;
        accountChart.update();

        const sum = selectedData.reduce((a, b) => a + b, 0);
        totalLabel.textContent = sum + ' akun baru';
    }

    roleFilter.addEventListener('change', updateChart);
    periodFilter.addEventListener('change', updateChart);
});
</script>
@endpush