@extends('layouts.dashboard')

@php
    $role = 'farmer';
    $active = 'orders';
@endphp

@section('title', 'Pesanan Masuk — TaniMaju')
@section('header_title', 'Pesanan Masuk dari Pembeli')
@section('eyebrow', 'MANAJEMEN PESANAN')
@section('welcome_title', 'Konfirmasi & Siapkan Pesanan Pembeli')
@section('header_subtitle', 'Periksa rincian pesanan yang masuk, siapkan hasil panen, dan serahkan ke distributor sesuai jadwal.')

@section('content')
<div class="space-y-6">
    {{-- FILTER TAB STATUS --}}
    <div class="flex flex-wrap gap-2">
        <button type="button" class="px-4 py-2 rounded-xl bg-[#0D4A2E] text-white text-xs font-semibold">Semua (5)</button>
        <button type="button" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-medium">Perlu Konfirmasi (2)</button>
        <button type="button" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-medium">Sedang Dikemas (1)</button>
        <button type="button" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-medium">Dalam Pengiriman (2)</button>
    </div>

    {{-- DAFTAR KARTU PESANAN MASUK --}}
    <div class="space-y-4">
        {{-- PESANAN 1: PERLU KONFIRMASI --}}
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <span class="text-[11px] font-bold text-[#0D4A2E]">#ORD-20261202-19 · Dipesan 20 menit lalu</span>
                    <h3 class="font-heading text-base font-bold text-slate-900">Pembeli: CV Segar Makmur</h3>
                </div>
                <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700">Menunggu Konfirmasi Anda</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-4 rounded-xl bg-slate-50 border border-slate-100 text-xs mb-4">
                <div>
                    <span class="block text-[11px] text-slate-400">Komoditas</span>
                    <strong class="text-slate-800">Beras Pandan Wangi</strong>
                </div>
                <div>
                    <span class="block text-[11px] text-slate-400">Jumlah Pesanan</span>
                    <strong class="text-slate-800">150 Kg (3 Karung)</strong>
                </div>
                <div>
                    <span class="block text-[11px] text-slate-400">Total Pendapatan Anda</span>
                    <strong class="text-[#0D4A2E]">Rp 2.175.000</strong>
                </div>
                <div>
                    <span class="block text-[11px] text-slate-400">Jadwal Penjemputan</span>
                    <strong class="text-slate-800">Besok, 09:00 WIB</strong>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-xs text-slate-500">Catatan pembeli: <em>"Mohon dikemas dalam karung 50 Kg yang rapat."</em></p>
                <div class="flex items-center gap-2">
                    <button type="button" class="px-4 py-2 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold transition">
                        Tolak Pesanan
                    </button>
                    <button type="button" class="px-4 py-2 rounded-xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs font-semibold transition">
                        Terima & Siapkan Panen
                    </button>
                </div>
            </div>
        </div>

        {{-- PESANAN 2: SIAP DIJEMPUT DISTRIBUTOR --}}
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <span class="text-[11px] font-bold text-[#0D4A2E]">#ORD-20261201-07 · Kemarin</span>
                    <h3 class="font-heading text-base font-bold text-slate-900">Pembeli: Resto Bumbu Desa</h3>
                </div>
                <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-sky-50 text-sky-700">Menunggu Penjemputan Kurir</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-4 rounded-xl bg-slate-50 border border-slate-100 text-xs mb-4">
                <div>
                    <span class="block text-[11px] text-slate-400">Komoditas</span>
                    <strong class="text-slate-800">Cabai Rawit Merah</strong>
                </div>
                <div>
                    <span class="block text-[11px] text-slate-400">Jumlah Pesanan</span>
                    <strong class="text-slate-800">30 Kg</strong>
                </div>
                <div>
                    <span class="block text-[11px] text-slate-400">Total Pendapatan Anda</span>
                    <strong class="text-[#0D4A2E]">Rp 1.050.000</strong>
                </div>
                <div>
                    <span class="block text-[11px] text-slate-400">Kurir Distributor</span>
                    <strong class="text-slate-800">Logistik Tani Jaya</strong>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-xs text-slate-500">Pastikan hasil panen sudah ditimbang dan siap di titik kumpul Desa Sukamaju.</p>
                <button type="button" class="px-4 py-2 rounded-xl bg-[#E6F2EC] hover:bg-[#DCECE2] text-[#0D4A2E] text-xs font-bold transition">
                    Konfirmasi Barang Sudah Diserahkan
                </button>
            </div>
        </div>
    </div>
</div>
@endsection