@extends('layouts.dashboard', ['role' => 'admin', 'active' => 'orders'])

@section('title', 'Pesanan & Transaksi — TaniMaju')
@section('header_title', 'Pesanan & Transaksi')
@section('welcome_title', 'Monitoring pesanan & arus transaksi.')
@section('header_subtitle', 'Pantau status pembayaran, pengiriman logistik distributor, dan penyelesaian dana ke petani.')

@section('header_action')
    <a href="#" class="inline-flex items-center gap-2 bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl transition shadow-xs">
        <i data-lucide="download" class="w-4 h-4"></i>
        <span>Ekspor laporan</span>
    </a>
@endsection

@section('content')
{{-- 4 KARTU STATISTIK --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                <i data-lucide="wallet" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">+21.6%</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Total Nilai Transaksi</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">Rp 486,2 Jt</div>
        <div class="text-[11px] text-slate-400 mt-1">Periode Desember 2026</div>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                <i data-lucide="shopping-cart" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">842 Order</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Pesanan Selesai</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">798</div>
        <div class="text-[11px] text-slate-400 mt-1">Tingkat keberhasilan 94.7%</div>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                <i data-lucide="truck" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">Aktif</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Dalam Pengiriman</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">31</div>
        <div class="text-[11px] text-slate-400 mt-1">Ditangani armada distributor</div>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                <i data-lucide="clock" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">Escrow</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Menunggu Pencairan</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">Rp 18,4 Jt</div>
        <div class="text-[11px] text-slate-400 mt-1">13 transaksi siap diteruskan</div>
    </div>
</div>

{{-- TABEL RIWAYAT PESANAN --}}
<div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-5">
        <div>
            <h3 class="font-heading text-base font-bold text-slate-900">Riwayat Pesanan & Transaksi</h3>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Lacak kode invoice, pihak pembeli, petani penyedia, hingga status logistik.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <input type="text" placeholder="Cari No. Invoice / Pembeli..." class="px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:border-[#0D4A2E]">
            <select class="px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm bg-white text-slate-700 font-medium cursor-pointer focus:outline-none focus:border-[#0D4A2E]">
                <option value="">Semua Status</option>
                <option value="paid">Lunas / Diproses</option>
                <option value="shipping">Dikirim</option>
                <option value="completed">Selesai</option>
                <option value="pending">Menunggu Pembayaran</option>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                    <th class="py-3 px-4">ID Pesanan</th>
                    <th class="py-3 px-4">Pembeli</th>
                    <th class="py-3 px-4">Komoditas & Petani</th>
                    <th class="py-3 px-4">Total Nominal</th>
                    <th class="py-3 px-4">Pembayaran</th>
                    <th class="py-3 px-4">Status Pesanan</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="py-3.5 px-4">
                        <div class="font-bold text-[#0D4A2E]">#INV-20261201-842</div>
                        <div class="text-xs text-slate-400">01 Des 2026, 14:20</div>
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="font-semibold text-slate-900">CV Agro Segar Mandiri</div>
                        <div class="text-xs text-slate-400">Distributor</div>
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="text-slate-900">Beras Pandan Wangi (500 kg)</div>
                        <div class="text-xs text-slate-400">Petani: H. Dedi Kurniawan</div>
                    </td>
                    <td class="py-3.5 px-4 font-bold text-slate-900">Rp 7.250.000</td>
                    <td class="py-3.5 px-4">
                        <span class="bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-lg text-xs font-semibold">Lunas (QRIS/VA)</span>
                    </td>
                    <td class="py-3.5 px-4">
                        <span class="bg-blue-100 text-blue-800 px-2.5 py-1 rounded-lg text-xs font-semibold">Dalam Pengiriman</span>
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <button type="button" class="px-3 py-1.5 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 rounded-lg text-xs font-semibold transition">Lacak</button>
                    </td>
                </tr>
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="py-3.5 px-4">
                        <div class="font-bold text-[#0D4A2E]">#INV-20261201-841</div>
                        <div class="text-xs text-slate-400">01 Des 2026, 11:05</div>
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="font-semibold text-slate-900">Restoran Sunda Rasa</div>
                        <div class="text-xs text-slate-400">Pembeli B2B</div>
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="text-slate-900">Cabai Rawit Merah (25 kg)</div>
                        <div class="text-xs text-slate-400">Petani: Ujang Suryana</div>
                    </td>
                    <td class="py-3.5 px-4 font-bold text-slate-900">Rp 1.050.000</td>
                    <td class="py-3.5 px-4">
                        <span class="bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-lg text-xs font-semibold">Lunas</span>
                    </td>
                    <td class="py-3.5 px-4">
                        <span class="bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-lg text-xs font-semibold">Selesai</span>
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <button type="button" class="px-3 py-1.5 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 rounded-lg text-xs font-semibold transition">Invoice</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection