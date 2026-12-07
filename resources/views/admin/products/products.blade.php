@extends('layouts.dashboard', ['role' => 'admin', 'active' => 'products'])

@section('title', 'Kategori & Produk — TaniMaju')
@section('header_title', 'Kategori & Produk')
@section('welcome_title', 'Katalog komoditas & manajemen kategori.')
@section('header_subtitle', 'Kelola kategori hasil pertanian, harga acuan pasar, dan ketersediaan stok petani.')

@section('header_action')
    <a href="#" class="inline-flex items-center gap-2 bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl transition shadow-xs">
        <i data-lucide="folder-plus" class="w-4 h-4"></i>
        <span>Tambah kategori</span>
    </a>
@endsection

@section('content')
{{-- 4 KARTU KATEGORI --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs flex items-center justify-between">
        <div>
            <div class="text-xs text-slate-500 font-medium">Beras & Biji-bijian</div>
            <div class="font-heading text-xl font-extrabold text-slate-900 mt-1">94 Produk</div>
        </div>
        <span class="w-11 h-11 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
            <i data-lucide="wheat" class="w-5 h-5"></i>
        </span>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs flex items-center justify-between">
        <div>
            <div class="text-xs text-slate-500 font-medium">Sayuran Segar</div>
            <div class="font-heading text-xl font-extrabold text-slate-900 mt-1">148 Produk</div>
        </div>
        <span class="w-11 h-11 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
            <i data-lucide="leaf" class="w-5 h-5"></i>
        </span>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs flex items-center justify-between">
        <div>
            <div class="text-xs text-slate-500 font-medium">Buah-buahan</div>
            <div class="font-heading text-xl font-extrabold text-slate-900 mt-1">82 Produk</div>
        </div>
        <span class="w-11 h-11 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
            <i data-lucide="apple" class="w-5 h-5"></i>
        </span>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs flex items-center justify-between">
        <div>
            <div class="text-xs text-slate-500 font-medium">Rempah & Rimpang</div>
            <div class="font-heading text-xl font-extrabold text-slate-900 mt-1">62 Produk</div>
        </div>
        <span class="w-11 h-11 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
            <i data-lucide="flame" class="w-5 h-5"></i>
        </span>
    </div>
</div>

{{-- TABEL DAFTAR PRODUK --}}
<div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-5">
        <div>
            <h3 class="font-heading text-base font-bold text-slate-900">Daftar Produk Komoditas (386 Aktif)</h3>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Moderasi harga jual petani, kualitas grade, dan status tayangan katalog.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <input type="text" placeholder="Cari komoditas atau petani..." class="px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:border-[#0D4A2E]">
            <select class="px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm bg-white text-slate-700 font-medium cursor-pointer focus:outline-none focus:border-[#0D4A2E]">
                <option value="">Semua Kategori</option>
                <option value="beras">Beras & Biji-bijian</option>
                <option value="sayuran">Sayuran Segar</option>
                <option value="buah">Buah-buahan</option>
                <option value="rempah">Rempah & Rimpang</option>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                    <th class="py-3 px-4">Produk Komoditas</th>
                    <th class="py-3 px-4">Kategori</th>
                    <th class="py-3 px-4">Petani / Penjual</th>
                    <th class="py-3 px-4">Harga / Satuan</th>
                    <th class="py-3 px-4">Stok Tersedia</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="py-3.5 px-4">
                        <div class="font-bold text-slate-900">Beras Organik Pandan Wangi (Grade A)</div>
                        <div class="text-xs text-slate-400">SKU: PRD-2026-081</div>
                    </td>
                    <td class="py-3.5 px-4 text-slate-700">Beras & Biji-bijian</td>
                    <td class="py-3.5 px-4 text-slate-700">H. Dedi Kurniawan</td>
                    <td class="py-3.5 px-4 font-bold text-slate-900">Rp 14.500 / kg</td>
                    <td class="py-3.5 px-4 text-slate-700">1.250 kg</td>
                    <td class="py-3.5 px-4">
                        <span class="bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-lg text-xs font-semibold">Tayang</span>
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <button type="button" class="px-3 py-1.5 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 rounded-lg text-xs font-semibold transition">Kelola</button>
                    </td>
                </tr>
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="py-3.5 px-4">
                        <div class="font-bold text-slate-900">Cabai Rawit Merah Petik Segar</div>
                        <div class="text-xs text-slate-400">SKU: PRD-2026-119</div>
                    </td>
                    <td class="py-3.5 px-4 text-slate-700">Sayuran Segar</td>
                    <td class="py-3.5 px-4 text-slate-700">Ujang Suryana</td>
                    <td class="py-3.5 px-4 font-bold text-slate-900">Rp 42.000 / kg</td>
                    <td class="py-3.5 px-4 text-amber-700 font-semibold">45 kg (Menipis)</td>
                    <td class="py-3.5 px-4">
                        <span class="bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-lg text-xs font-semibold">Tayang</span>
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <button type="button" class="px-3 py-1.5 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 rounded-lg text-xs font-semibold transition">Kelola</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection