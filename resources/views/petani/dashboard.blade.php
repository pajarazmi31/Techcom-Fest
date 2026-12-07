@extends('layouts.dashboard')

@php
    $role = 'farmer';
    $active = 'dashboard';
@endphp

@section('title', 'Dashboard Petani — TaniMaju')
@section('header_title', 'Ringkasan Kebun & Penjualan')
@section('eyebrow', 'RINGKASAN AKTIVITAS')
@section('welcome_title', 'Selamat datang kembali, Pak Budi!')
@section('header_subtitle', 'Pantau stok hasil panen, pesanan masuk dari pembeli, dan pendapatan kebun Anda hari ini.')

@section('header_action')
    <a href="{{ route('petani.harvests') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs font-semibold shadow-xs transition">
        <i data-lucide="plus" class="w-4 h-4"></i>
        <span>Tambah Hasil Panen</span>
    </a>
@endsection

@section('content')
<div class="space-y-6">
    {{-- KARTU STATISTIK --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                    <i data-lucide="wheat" class="w-5 h-5"></i>
                </span>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">4 komoditas</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Total Stok Siap Jual</p>
            <h3 class="font-heading text-2xl font-extrabold text-slate-900 mt-1">830 Kg</h3>
            <p class="text-[11px] text-slate-400 mt-1">Tampil aktif di katalog pembeli</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                </span>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700">Perlu respon</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Pesanan Masuk Baru</p>
            <h3 class="font-heading text-2xl font-extrabold text-slate-900 mt-1">3</h3>
            <p class="text-[11px] text-slate-400 mt-1">Menunggu konfirmasi ketersediaan</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </span>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">+18,5%</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Pendapatan Bulan Ini</p>
            <h3 class="font-heading text-2xl font-extrabold text-slate-900 mt-1">Rp 12,4 Jt</h3>
            <p class="text-[11px] text-slate-400 mt-1">Dari 14 transaksi selesai</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                    <i data-lucide="map-pin" class="w-5 h-5"></i>
                </span>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">Terverifikasi</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Total Luas Lahan</p>
            <h3 class="font-heading text-2xl font-extrabold text-slate-900 mt-1">1,5 Ha</h3>
            <p class="text-[11px] text-slate-400 mt-1">Desa Sukamaju · 2 petak lahan</p>
        </div>
    </div>

    {{-- GRID UTAMA --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- TABEL PESANAN MASUK TERBARU --}}
        <div class="lg:col-span-2 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-heading text-base font-bold text-slate-900">Pesanan Masuk Terbaru</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Segera konfirmasi pesanan agar distributor dapat menjadwalkan penjemputan</p>
                </div>
                <a href="{{ route('petani.orders') }}" class="text-xs font-semibold text-[#0D4A2E] hover:underline">Kelola semua</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-3 pr-4">Pembeli</th>
                            <th class="py-3 px-4">Komoditas</th>
                            <th class="py-3 px-4">Total Nilai</th>
                            <th class="py-3 pl-4 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 pr-4 font-bold text-slate-800">CV Segar Makmur</td>
                            <td class="py-3.5 px-4 text-slate-600">Beras Pandan Wangi · 150 Kg</td>
                            <td class="py-3.5 px-4 font-semibold text-[#0D4A2E]">Rp 2.175.000</td>
                            <td class="py-3.5 pl-4 text-right">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700">Baru Masuk</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 pr-4 font-bold text-slate-800">Resto Bumbu Desa</td>
                            <td class="py-3.5 px-4 text-slate-600">Cabai Rawit Merah · 30 Kg</td>
                            <td class="py-3.5 px-4 font-semibold text-[#0D4A2E]">Rp 1.050.000</td>
                            <td class="py-3.5 pl-4 text-right">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-sky-50 text-sky-700">Siap Dijemput</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 pr-4 font-bold text-slate-800">Pasar Segar Nusantara</td>
                            <td class="py-3.5 px-4 text-slate-600">Tomat Segar · 100 Kg</td>
                            <td class="py-3.5 px-4 font-semibold text-[#0D4A2E]">Rp 900.000</td>
                            <td class="py-3.5 pl-4 text-right">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Selesai</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- KARTU PENDAMPING & STOK MENIPIS --}}
        <div class="flex flex-col gap-5">
            <div class="bg-[#0D4A2E] text-white rounded-2xl p-6 shadow-xs">
                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-300">PENDAMPING PETANI ANDA</span>
                <h3 class="font-heading text-lg font-bold mt-1.5">Rina Kartika</h3>
                <p class="text-xs text-emerald-100/90 mt-1.5 leading-relaxed">
                    Butuh bantuan memperbarui harga panen atau memahami rincian pesanan? Hubungi pendamping Anda kapan saja.
                </p>
                <a href="{{ route('petani.assistance') }}" class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 rounded-xl bg-white text-[#0D4A2E] text-xs font-bold hover:bg-emerald-50 transition">
                    <span>Minta bantuan pendamping</span>
                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs flex-1">
                <h3 class="font-heading text-base font-bold text-slate-900">Info Stok & Jadwal Panen</h3>
                <p class="text-xs text-slate-500 mt-0.5 mb-4">Perbarui stok secara berkala</p>

                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                        <div>
                            <strong class="block text-slate-800">Beras Pandan Wangi</strong>
                            <span class="text-[11px] text-slate-500">Rp 14.500 / Kg</span>
                        </div>
                        <span class="font-bold text-[#0D4A2E]">500 Kg</span>
                    </div>
                    <div class="flex items-center justify-between p-3 rounded-xl bg-amber-50/60 border border-amber-100 text-xs">
                        <div>
                            <strong class="block text-slate-800">Cabai Rawit Merah</strong>
                            <span class="text-[11px] text-slate-500">Rp 35.000 / Kg</span>
                        </div>
                        <span class="font-bold text-amber-700">Sisa 30 Kg</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection