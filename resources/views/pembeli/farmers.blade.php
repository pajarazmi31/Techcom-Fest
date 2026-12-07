@extends('layouts.dashboard')

@php
    $role = 'buyer';
    $active = 'farmers';
@endphp

@section('title', 'Direktori Petani — TaniMaju')
@section('header_title', 'Direktori Petani Mitra')
@section('eyebrow', 'JARINGAN PETANI LOKAL')
@section('welcome_title', 'Kenali Petani & Sumber Hasil Panen Anda')
@section('header_subtitle', 'Lihat profil kebun, lokasi lahan, komoditas unggulan, dan reputasi pengiriman setiap petani.')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    {{-- PETANI 1 --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-[#DCECE2] text-[#0D4A2E] font-bold text-sm flex items-center justify-center">PB</div>
                    <div>
                        <h3 class="font-heading text-sm font-bold text-slate-900">Pak Budi Santoso</h3>
                        <span class="text-[11px] text-slate-500">Poktan Sri Makmur · Desa Sukamaju</span>
                    </div>
                </div>
                <span class="px-2 py-1 rounded-lg bg-amber-50 text-amber-600 text-xs font-bold">★ 4.9</span>
            </div>

            <p class="text-xs text-slate-600 leading-relaxed mb-4">
                Mengelola 1,5 Ha lahan sawah irigasi dan kebun hortikultura organik. Berpengalaman 12 tahun memasok beras premium dan sayuran segar.
            </p>

            <div class="flex flex-wrap gap-1.5 mb-5">
                <span class="px-2.5 py-1 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] text-[11px] font-semibold">Beras Pandan Wangi</span>
                <span class="px-2.5 py-1 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] text-[11px] font-semibold">Tomat Organik</span>
                <span class="px-2.5 py-1 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] text-[11px] font-semibold">Cabai Rawit</span>
            </div>
        </div>

        <a href="{{ route('pembeli.dashboard') }}" class="w-full py-2.5 rounded-xl bg-[#E6F2EC] hover:bg-[#DCECE2] text-[#0D4A2E] text-xs font-bold text-center transition">
            Lihat Produk Petani Ini
        </a>
    </div>

    {{-- PETANI 2 --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-[#DCECE2] text-[#0D4A2E] font-bold text-sm flex items-center justify-center">AK</div>
                    <div>
                        <h3 class="font-heading text-sm font-bold text-slate-900">Asep Kurnia</h3>
                        <span class="text-[11px] text-slate-500">Poktan Harapan · Desa Cibiru</span>
                    </div>
                </div>
                <span class="px-2 py-1 rounded-lg bg-amber-50 text-amber-600 text-xs font-bold">★ 4.8</span>
            </div>

            <p class="text-xs text-slate-600 leading-relaxed mb-4">
                Spesialis budidaya cabai merah keriting dan bumbu dapur dataran tinggi dengan jadwal panen rutin dua kali seminggu.
            </p>

            <div class="flex flex-wrap gap-1.5 mb-5">
                <span class="px-2.5 py-1 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] text-[11px] font-semibold">Cabai Merah Keriting</span>
                <span class="px-2.5 py-1 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] text-[11px] font-semibold">Bawang Daun</span>
            </div>
        </div>

        <a href="{{ route('pembeli.dashboard') }}" class="w-full py-2.5 rounded-xl bg-[#E6F2EC] hover:bg-[#DCECE2] text-[#0D4A2E] text-xs font-bold text-center transition">
            Lihat Produk Petani Ini
        </a>
    </div>

    {{-- PETANI 3 --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-[#DCECE2] text-[#0D4A2E] font-bold text-sm flex items-center justify-center">SY</div>
                    <div>
                        <h3 class="font-heading text-sm font-bold text-slate-900">Suryana</h3>
                        <span class="text-[11px] text-slate-500">Poktan Tani Jaya · Desa Cipaku</span>
                    </div>
                </div>
                <span class="px-2 py-1 rounded-lg bg-amber-50 text-amber-600 text-xs font-bold">★ 4.7</span>
            </div>

            <p class="text-xs text-slate-600 leading-relaxed mb-4">
                Lahan hortikultura 2,0 Ha dengan kapasitas panen kentang granola dan wortel skala grosir untuk pasar induk dan distributor.
            </p>

            <div class="flex flex-wrap gap-1.5 mb-5">
                <span class="px-2.5 py-1 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] text-[11px] font-semibold">Kentang Granola</span>
                <span class="px-2.5 py-1 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] text-[11px] font-semibold">Wortel Segar</span>
            </div>
        </div>

        <a href="{{ route('pembeli.dashboard') }}" class="w-full py-2.5 rounded-xl bg-[#E6F2EC] hover:bg-[#DCECE2] text-[#0D4A2E] text-xs font-bold text-center transition">
            Lihat Produk Petani Ini
        </a>
    </div>
</div>
@endsection