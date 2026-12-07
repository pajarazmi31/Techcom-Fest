@extends('layouts.dashboard', ['role' => 'admin', 'active' => 'farmers'])

@section('title', 'Data Petani — TaniMaju')
@section('header_title', 'Data Petani')
@section('welcome_title', 'Direktori petani & validasi lahan.')
@section('header_subtitle', 'Pantau profil petani binaan, kelompok tani, luas lahan, serta komoditas unggulan.')

@section('header_action')
    <a href="#" class="inline-flex items-center gap-2 bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl transition shadow-xs">
        <i data-lucide="user-plus" class="w-4 h-4"></i>
        <span>Tambah petani</span>
    </a>
@endsection

@section('content')
{{-- 4 KARTU STATISTIK --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                <i data-lucide="wheat" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">+14 Petani</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Total Petani Binaan</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">412</div>
        <div class="text-[11px] text-slate-400 mt-1">Tergabung dalam 38 Poktan</div>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                <i data-lucide="map" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">Terdata</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Total Luas Lahan</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">648,5 Ha</div>
        <div class="text-[11px] text-slate-400 mt-1">Hortikultura & Pangan</div>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                <i data-lucide="calendar-clock" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6F2EC] text-[#0D4A2E]">Bulan Ini</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Siap Panen</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">74 Petani</div>
        <div class="text-[11px] text-slate-400 mt-1">Estimasi 128 Ton komoditas</div>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">
                <i data-lucide="shield-alert" class="w-4 h-4"></i>
            </span>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800">Perlu Validasi</span>
        </div>
        <div class="text-xs text-slate-500 font-medium">Lahan Belum Verifikasi</div>
        <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">6 Lahan</div>
        <div class="text-[11px] text-slate-400 mt-1">Menunggu tinjauan pendamping</div>
    </div>
</div>

{{-- TABEL DIREKTORI PETANI --}}
<div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-5">
        <div>
            <h3 class="font-heading text-base font-bold text-slate-900">Direktori Petani & Lahan</h3>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Informasi profil petani, komoditas unggulan, serta pendamping yang bertugas.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <input type="text" placeholder="Cari petani / Poktan..." class="px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:border-[#0D4A2E]">
            <select class="px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm bg-white text-slate-700 font-medium cursor-pointer focus:outline-none focus:border-[#0D4A2E]">
                <option value="">Semua Komoditas</option>
                <option value="padi">Padi & Beras</option>
                <option value="cabai">Cabai Merah</option>
                <option value="sayuran">Sayuran Daun</option>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                    <th class="py-3 px-4">Nama Petani & Poktan</th>
                    <th class="py-3 px-4">Lokasi Lahan</th>
                    <th class="py-3 px-4">Luas Lahan</th>
                    <th class="py-3 px-4">Komoditas Utama</th>
                    <th class="py-3 px-4">Pendamping</th>
                    <th class="py-3 px-4">Status Lahan</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="py-3.5 px-4">
                        <div class="font-bold text-slate-900">H. Dedi Kurniawan</div>
                        <div class="text-xs text-slate-400">Poktan Sri Rejeki • ID: PTN-001</div>
                    </td>
                    <td class="py-3.5 px-4 text-slate-700">Winduraja, Kawali</td>
                    <td class="py-3.5 px-4 font-bold text-slate-900">2,4 Ha</td>
                    <td class="py-3.5 px-4 text-slate-700">Beras Pandan Wangi</td>
                    <td class="py-3.5 px-4 text-slate-700">Rina Marlina, S.P.</td>
                    <td class="py-3.5 px-4">
                        <span class="bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-lg text-xs font-semibold">Terverifikasi</span>
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <button type="button" class="px-3 py-1.5 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 rounded-lg text-xs font-semibold transition">Profil Lahan</button>
                    </td>
                </tr>
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="py-3.5 px-4">
                        <div class="font-bold text-slate-900">Ujang Suryana</div>
                        <div class="text-xs text-slate-400">Poktan Tani Mukti • ID: PTN-014</div>
                    </td>
                    <td class="py-3.5 px-4 text-slate-700">Sukaratu, Tasikmalaya</td>
                    <td class="py-3.5 px-4 font-bold text-slate-900">1,1 Ha</td>
                    <td class="py-3.5 px-4 text-slate-700">Cabai Rawit Merah & Tomat</td>
                    <td class="py-3.5 px-4 text-slate-700">Fajar Nugraha</td>
                    <td class="py-3.5 px-4">
                        <span class="bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-lg text-xs font-semibold">Terverifikasi</span>
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <button type="button" class="px-3 py-1.5 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 rounded-lg text-xs font-semibold transition">Profil Lahan</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection