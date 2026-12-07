@extends('layouts.dashboard')

@php
    $role = 'buyer';
    $active = 'orders';
@endphp

@section('title', 'Lacak Pengiriman #ORD-20261202-19 — TaniMaju')
@section('header_title', 'Lacak Pengiriman')
@section('eyebrow', 'PELACAKAN LOGISTIK')
@section('welcome_title', 'Detail Perjalanan Hasil Tani')
@section('header_subtitle', 'Pantau setiap titik perpindahan komoditas dari kebun petani hingga tiba di lokasi Anda.')

@section('content')
<div class="max-w-3xl mx-auto space-y-4">

    {{-- TOMBOL KEMBALI & HEADER STATUS --}}
    <div class="flex items-center justify-between gap-3">
        <a href="{{ route('pembeli.orders') }}"
            class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-600 hover:text-[#0D4A2E] transition">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar Pesanan</span>
        </a>
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#E6F2EC] text-[#0D4A2E]">
            Sedang Dikirim
        </span>
    </div>

    {{-- KARTU 1: ESTIMASI TIBA & STEPPER 3 TAHAP (ALA SHOPEE) --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 shadow-2xs">
        <div class="flex flex-wrap items-baseline justify-between gap-2 mb-6">
            <div>
                <span class="text-[11px] font-medium text-slate-400 block">Estimasi Tiba di Tujuan</span>
                <h2 class="font-heading text-lg sm:text-xl font-bold text-[#0D4A2E]">
                    Hari ini, 4 Des — 16:30 WIB
                </h2>
            </div>
            <span class="text-xs text-slate-500">Order ID: <strong class="text-slate-800">#ORD-20261202-19</strong></span>
        </div>

        {{-- Stepper Horizontal --}}
        <div class="relative flex items-start justify-between max-w-xl mx-auto pt-1 pb-2">
            {{-- Garis Penghubung Background --}}
            <div class="absolute top-5 left-[16%] right-[16%] h-0.5 bg-slate-200 z-0">
                {{-- Garis Progress Aktif (50% menuju tahap tengah) --}}
                <div class="h-full w-1/2 bg-[#0D4A2E]"></div>
            </div>

            {{-- Tahap 1: Selesai --}}
            <div class="relative z-10 flex flex-col items-center text-center w-1/3">
                <div class="w-9 h-9 rounded-lg bg-[#0D4A2E] text-white flex items-center justify-center shadow-xs mb-2">
                    <i class="fa-solid fa-box-open text-sm"></i>
                </div>
                <span class="text-[11px] sm:text-xs font-bold text-[#0D4A2E]">Sedang Dikirim</span>
                <span class="text-[10px] text-slate-400 mt-0.5">Lolos Sortir Panen</span>
            </div>

            {{-- Tahap 2: Aktif Saat Ini --}}
            <div class="relative z-10 flex flex-col items-center text-center w-1/3">
                <div class="w-9 h-9 rounded-lg bg-[#E6F2EC] border-2 border-[#0D4A2E] text-[#0D4A2E] flex items-center justify-center mb-2">
                    <i class="fa-solid fa-truck-fast text-sm"></i>
                </div>
                <span class="text-[11px] sm:text-xs font-bold text-slate-800">Menuju Alamatmu</span>
                <span class="text-[10px] text-slate-400 mt-0.5">Armada Pickup</span>
            </div>

            {{-- Tahap 3: Belum --}}
            <div class="relative z-10 flex flex-col items-center text-center w-1/3">
                <div class="w-9 h-9 rounded-lg bg-slate-100 border border-slate-200 text-slate-400 flex items-center justify-center mb-2">
                    <i class="fa-solid fa-circle-check text-sm"></i>
                </div>
                <span class="text-[11px] sm:text-xs font-medium text-slate-400">Pesanan Tiba</span>
                <span class="text-[10px] text-slate-400 mt-0.5">Gudang Pembeli</span>
            </div>
        </div>
    </div>

    {{-- KARTU 2: GARANSI KESEGARAN PANEN (PENGGANTI GARANSI TIBA SHOPEE) --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl px-5 py-3.5 shadow-2xs flex items-center gap-3 text-xs">
        <div class="w-8 h-8 rounded-full bg-emerald-50 text-[#0D4A2E] flex items-center justify-center shrink-0">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <p class="text-slate-600 leading-relaxed">
            <strong class="text-slate-800">Garansi Kesegaran Panen:</strong> Dapatkan kompensasi potongan ongkir Rp 25.000 jika armada logistik tiba melewati batas waktu kesepakatan.
        </p>
    </div>

    {{-- KARTU 3: INFO KURIR, NO RESI & TIMELINE PELACAKAN --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 shadow-2xs">

        {{-- Header Ekspedisi Pertanian --}}
        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-[#0D4A2E] shrink-0">
                    <i class="fa-solid fa-wheat-awn text-lg"></i>
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="font-bold text-xs sm:text-sm text-slate-900">Logistik Tani Jaya — Armada Pickup</span>
                    </div>
                    <div class="flex items-center gap-2 mt-0.5 text-xs text-slate-500">
                        <span id="resiNumber" class="font-mono font-medium text-slate-700">TNJ-202612028891</span>
                        <button type="button" onclick="copyResi()"
                            class="text-slate-400 hover:text-[#0D4A2E] transition" title="Salin Nomor Resi">
                            <i class="fa-regular fa-copy"></i>
                        </button>
                        <span id="copyBadge" class="hidden text-[10px] font-semibold text-[#0D4A2E] bg-[#E6F2EC] px-1.5 py-0.5 rounded">
                            Tersalin
                        </span>
                    </div>
                </div>
            </div>

            <a href="{{ route('pembeli.orders') }}"
                class="px-3.5 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">
                Rincian Pesanan
            </a>
        </div>

        {{-- TIMELINE VERTIKAL PERJALANAN KURIR --}}
        <div class="pt-5 space-y-0">

            {{-- ITEM 1: STATUS TERBARU (HIJAU AKTIF) --}}
            <div class="flex gap-4">
                <div class="w-16 sm:w-20 text-right shrink-0 pt-0.5">
                    <span class="block text-[11px] font-bold text-[#0D4A2E]">Hari ini</span>
                    <span class="block text-[11px] text-[#0D4A2E]">13:10</span>
                </div>
                <div class="relative flex flex-col items-center">
                    <span class="w-3 h-3 rounded-full bg-[#0D4A2E] ring-4 ring-[#E6F2EC] mt-1 z-10"></span>
                    <span class="w-0.5 flex-1 bg-slate-200 my-1"></span>
                </div>
                <div class="pb-6 flex-1">
                    <p class="text-xs sm:text-sm font-bold text-[#0D4A2E] leading-snug">
                        Pesanan sedang dalam perjalanan menuju alamat tujuan Gudang CV Segar Makmur (Tasikmalaya).
                    </p>
                    <span class="inline-block mt-1 text-[11px] text-slate-500">
                        Driver: Kang Dedi Supriadi (Z 8412 TB) · Muatan 3 Karung (150 Kg)
                    </span>
                </div>
            </div>

            {{-- ITEM 2 --}}
            <div class="flex gap-4">
                <div class="w-16 sm:w-20 text-right shrink-0 pt-0.5">
                    <span class="block text-[11px] text-slate-400">Hari ini</span>
                    <span class="block text-[11px] text-slate-400">09:45</span>
                </div>
                <div class="relative flex flex-col items-center">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-300 mt-1.5 z-10"></span>
                    <span class="w-0.5 flex-1 bg-slate-200 my-1"></span>
                </div>
                <div class="pb-6 flex-1">
                    <p class="text-xs sm:text-sm text-slate-500 leading-snug">
                        Pesanan diberangkatkan dari Hub Sortir Pertanian Ciamis — Kawali.
                    </p>
                </div>
            </div>

            {{-- ITEM 3 --}}
            <div class="flex gap-4">
                <div class="w-16 sm:w-20 text-right shrink-0 pt-0.5">
                    <span class="block text-[11px] text-slate-400">03 Des</span>
                    <span class="block text-[11px] text-slate-400">16:20</span>
                </div>
                <div class="relative flex flex-col items-center">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-300 mt-1.5 z-10"></span>
                    <span class="w-0.5 flex-1 bg-slate-200 my-1"></span>
                </div>
                <div class="pb-6 flex-1">
                    <p class="text-xs sm:text-sm text-slate-500 leading-snug">
                        Komoditas telah ditimbang ulang (150,2 Kg) & lulus uji kadar air di Titik Kumpul Desa Sukamaju.
                    </p>
                </div>
            </div>

            {{-- ITEM 4 --}}
            <div class="flex gap-4">
                <div class="w-16 sm:w-20 text-right shrink-0 pt-0.5">
                    <span class="block text-[11px] text-slate-400">03 Des</span>
                    <span class="block text-[11px] text-slate-400">11:05</span>
                </div>
                <div class="relative flex flex-col items-center">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-300 mt-1.5 z-10"></span>
                    <span class="w-0.5 flex-1 bg-slate-200 my-1"></span>
                </div>
                <div class="pb-6 flex-1">
                    <p class="text-xs sm:text-sm text-slate-500 leading-snug">
                        Pesanan telah diserahkan oleh Petani (Pak Budi Santoso) kepada kurir logistik.
                    </p>
                </div>
            </div>

            {{-- ITEM 5: AWAL TRANSAKSI (TANPA GARIS BAWAH) --}}
            <div class="flex gap-4">
                <div class="w-16 sm:w-20 text-right shrink-0 pt-0.5">
                    <span class="block text-[11px] text-slate-400">02 Des</span>
                    <span class="block text-[11px] text-slate-400">14:30</span>
                </div>
                <div class="relative flex flex-col items-center">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-300 mt-1.5 z-10"></span>
                </div>
                <div class="pb-1 flex-1">
                    <p class="text-xs sm:text-sm text-slate-500 leading-snug">
                        Petani telah mengonfirmasi pesanan & menyiapkan panen Beras Pandan Wangi.
                    </p>
                </div>
            </div>

        </div>
    </div>

</div>

{{-- SCRIPT SALIN NOMOR RESI --}}
<script>
function copyResi() {
    const resiText = document.getElementById('resiNumber').innerText;
    const badge = document.getElementById('copyBadge');
    navigator.clipboard.writeText(resiText).then(() => {
        badge.classList.remove('hidden');
        setTimeout(() => badge.classList.add('hidden'), 2000);
    });
}
</script>
@endsection