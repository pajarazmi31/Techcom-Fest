@extends('layouts.dashboard')

@php
    $role = 'buyer';
    $active = 'dashboard';
@endphp

@section('title', 'Ringkasan Pembeli — TaniMaju')
@section('header_title', 'Ringkasan Pembelian')
@section('eyebrow', 'RINGKASAN AKTIVITAS')
@section('welcome_title', 'Selamat datang kembali, CV Segar Makmur!')
@section('header_subtitle', 'Pantau status pesanan aktif, pengiriman barang, dan riwayat belanja hasil tani Anda.')

@section('header_action')
    <a href="{{ route('pembeli.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs font-semibold shadow-xs transition">
        <i data-lucide="store" class="w-4 h-4"></i>
        <span>Belanja di Katalog</span>
    </a>
@endsection

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center"><i data-lucide="truck" class="w-5 h-5"></i></span>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-sky-50 text-sky-700">Dalam proses</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Pesanan Aktif</p>
            <h3 class="font-heading text-2xl font-extrabold text-slate-900 mt-1">2</h3>
            <p class="text-[11px] text-slate-400 mt-1">Sedang dikemas & dikirim</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center"><i data-lucide="check-circle-2" class="w-5 h-5"></i></span>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">+4 bulan ini</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Pesanan Selesai</p>
            <h3 class="font-heading text-2xl font-extrabold text-slate-900 mt-1">28</h3>
            <p class="text-[11px] text-slate-400 mt-1">Total transaksi berhasil</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center"><i data-lucide="users" class="w-5 h-5"></i></span>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">Mitra</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Petani Langganan</p>
            <h3 class="font-heading text-2xl font-extrabold text-slate-900 mt-1">7</h3>
            <p class="text-[11px] text-slate-400 mt-1">Pemasok rutin Anda</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center"><i data-lucide="star" class="w-5 h-5"></i></span>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700">Belum diulas</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Menunggu Ulasan</p>
            <h3 class="font-heading text-2xl font-extrabold text-slate-900 mt-1">1</h3>
            <p class="text-[11px] text-slate-400 mt-1">Beri rating kualitas panen</p>
        </div>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-heading text-base font-bold text-slate-900">Pesanan Terakhir Anda</h3>
                <p class="text-xs text-slate-500 mt-0.5">Pantau status pengiriman hasil panen ke lokasi Anda</p>
            </div>
            <a href="{{ route('pembeli.orders') }}" class="text-xs font-semibold text-[#0D4A2E] hover:underline">Lacak semua pesanan</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 pr-4">ID Pesanan</th>
                        <th class="py-3 px-4">Petani</th>
                        <th class="py-3 px-4">Komoditas</th>
                        <th class="py-3 px-4">Total Bayar</th>
                        <th class="py-3 pl-4 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4 font-bold text-slate-800">#ORD-20261202-19</td>
                        <td class="py-3.5 px-4 text-slate-600">Pak Budi Santoso</td>
                        <td class="py-3.5 px-4 text-slate-600">Beras Pandan Wangi (150 Kg)</td>
                        <td class="py-3.5 px-4 font-bold text-[#0D4A2E]">Rp 2.250.000</td>
                        <td class="py-3.5 pl-4 text-right"><span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-sky-50 text-sky-700">Dalam Pengiriman</span></td>
                    </tr>
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4 font-bold text-slate-800">#ORD-20261125-11</td>
                        <td class="py-3.5 px-4 text-slate-600">Pak Budi Santoso</td>
                        <td class="py-3.5 px-4 text-slate-600">Beras Pandan Wangi (300 Kg)</td>
                        <td class="py-3.5 px-4 font-bold text-[#0D4A2E]">Rp 4.450.000</td>
                        <td class="py-3.5 pl-4 text-right"><span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Diterima</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection