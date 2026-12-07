@extends('layouts.dashboard')

@php
    $role = 'assistant';
    $active = 'orders';
@endphp

@section('title', 'Dampingi Transaksi — TaniMaju')
@section('header_title', 'Bantuan Pesanan & Pendampingan Transaksi')
@section('eyebrow', 'PENDAMPINGAN TRANSAKSI')
@section('welcome_title', 'Bantu Petani Memahami Pesanan & Kawal Transaksi')
@section('header_subtitle', 'Jelaskan rincian pesanan masuk kepada petani sebelum dikonfirmasi dan dampingi hingga pembayaran selesai.')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- DAFTAR PESANAN YANG MEMBUTUHKAN PENDAMPINGAN --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div>
                        <span class="text-[11px] font-bold text-[#0D4A2E]">#ORD-20261202-08</span>
                        <h3 class="font-heading text-base font-bold text-slate-900">Pesanan untuk Pak Asep Kurnia (Desa Cibiru)</h3>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700">Menunggu Penjelasan & Konfirmasi</span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-100 text-xs mb-4">
                    <div>
                        <span class="block text-[11px] text-slate-400">Pembeli</span>
                        <strong class="text-slate-800">CV Segar Makmur</strong>
                    </div>
                    <div>
                        <span class="block text-[11px] text-slate-400">Komoditas</span>
                        <strong class="text-slate-800">Cabai Merah (50 Kg)</strong>
                    </div>
                    <div>
                        <span class="block text-[11px] text-slate-400">Total Diterima Petani</span>
                        <strong class="text-[#0D4A2E]">Rp 1.600.000</strong>
                    </div>
                    <div>
                        <span class="block text-[11px] text-slate-400">Jadwal Jemput</span>
                        <strong class="text-slate-800">Besok, 08:00 WIB</strong>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-[11px] text-slate-500">Pastikan Pak Asep sudah menyetujui jumlah & jadwal sebelum klik konfirmasi.</p>
                    <div class="flex items-center gap-2">
                        <button type="button" class="px-4 py-2 rounded-xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs font-semibold transition">
                            Konfirmasi Terima Pesanan
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div>
                        <span class="text-[11px] font-bold text-[#0D4A2E]">#ORD-20261201-14</span>
                        <h3 class="font-heading text-base font-bold text-slate-900">Pesanan untuk Pak Dedi Setiawan (Desa Sukamaju)</h3>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-sky-50 text-sky-700">Proses Timbang & Kirim</span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-100 text-xs mb-4">
                    <div>
                        <span class="block text-[11px] text-slate-400">Pembeli</span>
                        <strong class="text-slate-800">Resto Bumbu Desa</strong>
                    </div>
                    <div>
                        <span class="block text-[11px] text-slate-400">Komoditas</span>
                        <strong class="text-slate-800">Beras Pandan Wangi (100 Kg)</strong>
                    </div>
                    <div>
                        <span class="block text-[11px] text-slate-400">Total Nilai</span>
                        <strong class="text-[#0D4A2E]">Rp 1.450.000</strong>
                    </div>
                    <div>
                        <span class="block text-[11px] text-slate-400">Distributor</span>
                        <strong class="text-slate-800">Logistik Tani Jaya</strong>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-[11px] text-slate-500">Dampingi proses penimbangan & serah terima ke kurir distributor.</p>
                    <button type="button" class="px-4 py-2 rounded-xl bg-[#E6F2EC] hover:bg-[#DCECE2] text-[#0D4A2E] text-xs font-bold transition">
                        Catat Selesai Didampingi
                    </button>
                </div>
            </div>
        </div>

        {{-- PANDUAN PENDAMPINGAN TRANSAKSI --}}
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs h-fit">
            <h3 class="font-heading text-base font-bold text-slate-900">Tahapan Dampingi Transaksi</h3>
            <p class="text-xs text-slate-500 mt-0.5 mb-4">Standar pendampingan agar petani aman bertransaksi</p>

            <div class="space-y-4 text-xs">
                <div class="flex items-start gap-3">
                    <span class="w-7 h-7 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] font-bold flex items-center justify-center shrink-0">1</span>
                    <div>
                        <strong class="block text-slate-800">Jelaskan Rincian Pesanan</strong>
                        <span class="text-slate-500">Sampaikan berat pesanan, harga per kg, total uang bersih, dan waktu pengambilan.</span>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-7 h-7 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] font-bold flex items-center justify-center shrink-0">2</span>
                    <div>
                        <strong class="block text-slate-800">Dampingi Sortir & Timbang</strong>
                        <span class="text-slate-500">Pastikan kualitas hasil panen dan timbangan sesuai sebelum diserahkan ke distributor.</span>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-7 h-7 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] font-bold flex items-center justify-center shrink-0">3</span>
                    <div>
                        <strong class="block text-slate-800">Verifikasi Pembayaran</strong>
                        <span class="text-slate-500">Bantu petani mengecek dana masuk ke rekening/dompet sebelum menutup pesanan.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection