@extends('layouts.dashboard', ['role' => 'admin', 'active' => 'complaints'])

@section('title', 'Pengaduan — TaniMaju')
@section('header_title', 'Pengaduan')
@section('welcome_title', 'Pusat laporan kendala & mediasi.')
@section('header_subtitle', 'Tinjau tiket pengaduan transaksi, kualitas komoditas, pencairan dana, maupun rute logistik.')

@section('content')
{{-- 4 KARTU STATISTIK --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                <i data-lucide="inbox" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">Bulan Ini</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Total Tiket Masuk</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">24</div>
        <div class="text-[11px] text-slate-400 mt-1">Dari pembeli & petani</div>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">
                <i data-lucide="alert-circle" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800">Prioritas</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Belum Ditangani</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">4</div>
        <div class="text-[11px] text-slate-400 mt-1">Menunggu respons admin</div>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                <i data-lucide="loader" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">Mediasi</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Sedang Diproses</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">3</div>
        <div class="text-[11px] text-slate-400 mt-1">Konfirmasi pihak terkait</div>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">+91.6%</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Selesai & Tuntas</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">17</div>
        <div class="text-[11px] text-slate-400 mt-1">Rata-rata penyelesaian 4 jam</div>
    </div>
</div>

{{-- TABEL TIKET PENGADUAN --}}
<div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-5">
        <div>
            <h3 class="font-heading text-base font-bold text-slate-900">Daftar Tiket Pengaduan</h3>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Tinjau laporan kendala dan lakukan mediasi antara pembeli, petani, atau distributor.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <input type="text" placeholder="Cari ID Tiket / Pelapor..." class="px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:border-[#0D4A2E]">
            <select class="px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm bg-white text-slate-700 font-medium cursor-pointer focus:outline-none focus:border-[#0D4A2E]">
                <option value="">Semua Status</option>
                <option value="open">Baru Masuk</option>
                <option value="process">Diproses</option>
                <option value="resolved">Selesai</option>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                    <th class="py-3 px-4">ID Tiket</th>
                    <th class="py-3 px-4">Pelapor</th>
                    <th class="py-3 px-4">Subjek & Ref. Pesanan</th>
                    <th class="py-3 px-4">Kategori</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="py-3.5 px-4">
                        <div class="font-bold text-slate-900">#TKT-089</div>
                        <div class="text-xs text-slate-400">Hari ini, 16:40</div>
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="font-semibold text-slate-900">Restoran Sunda Rasa</div>
                        <div class="text-xs text-slate-400">Pembeli B2B</div>
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="font-medium text-slate-900">Bobot cabai berkurang 1,5 kg saat diterima</div>
                        <div class="text-xs font-semibold text-[#0D4A2E]">Ref: #INV-20261201-841</div>
                    </td>
                    <td class="py-3.5 px-4 text-slate-700">Kualitas & Kuantitas</td>
                    <td class="py-3.5 px-4">
                        <span class="bg-rose-100 text-rose-800 px-2.5 py-1 rounded-lg text-xs font-semibold">Baru Masuk</span>
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <button type="button" class="px-3 py-1.5 bg-[#0D4A2E] hover:bg-[#093621] text-white rounded-lg text-xs font-semibold transition">Tangani</button>
                    </td>
                </tr>
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="py-3.5 px-4">
                        <div class="font-bold text-slate-900">#TKT-088</div>
                        <div class="text-xs text-slate-400">Kemarin, 14:15</div>
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="font-semibold text-slate-900">Asep Sunandar</div>
                        <div class="text-xs text-slate-400">Petani</div>
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="font-medium text-slate-900">Dana pencairan penjualan beras belum masuk rekening</div>
                        <div class="text-xs font-semibold text-[#0D4A2E]">Ref: #INV-20261129-819</div>
                    </td>
                    <td class="py-3.5 px-4 text-slate-700">Pencairan Dana</td>
                    <td class="py-3.5 px-4">
                        <span class="bg-amber-100 text-amber-800 px-2.5 py-1 rounded-lg text-xs font-semibold">Sedang Diproses</span>
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <button type="button" class="px-3 py-1.5 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 rounded-lg text-xs font-semibold transition">Pantau</button>
                    </td>
                </tr>
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="py-3.5 px-4">
                        <div class="font-bold text-slate-900">#TKT-087</div>
                        <div class="text-xs text-slate-400">28 Nov 2026</div>
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="font-semibold text-slate-900">CV Agro Segar Mandiri</div>
                        <div class="text-xs text-slate-400">Distributor</div>
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="font-medium text-slate-900">Titik koordinat penjemputan Poktan tidak akurat</div>
                        <div class="text-xs font-semibold text-[#0D4A2E]">Ref: #INV-20261128-804</div>
                    </td>
                    <td class="py-3.5 px-4 text-slate-700">Logistik & Rute</td>
                    <td class="py-3.5 px-4">
                        <span class="bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-lg text-xs font-semibold">Selesai</span>
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <button type="button" class="px-3 py-1.5 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 rounded-lg text-xs font-semibold transition">Arsip</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection