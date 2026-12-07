@extends('layouts.dashboard')

@php
    $role = 'farmer';
    $active = 'sales';
@endphp

@section('title', 'Riwayat Penjualan — TaniMaju')
@section('header_title', 'Riwayat Penjualan & Pendapatan')
@section('eyebrow', 'KEUANGAN PETANI')
@section('welcome_title', 'Catatan Penjualan & Pencairan Dana')
@section('header_subtitle', 'Pantau seluruh hasil penjualan panen Anda yang telah selesai dan status pencairan pembayarannya.')

@section('header_action')
    <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
        <i data-lucide="printer" class="w-4 h-4"></i>
        <span>Cetak Rekap</span>
    </button>
@endsection

@section('content')
<div class="space-y-6">
    {{-- RINGKASAN KEUANGAN --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <p class="text-xs font-medium text-slate-500">Total Pendapatan Bersih (2026)</p>
            <h3 class="font-heading text-2xl font-extrabold text-[#0D4A2E] mt-1">Rp 68.450.000</h3>
            <p class="text-[11px] text-slate-400 mt-1">Dari 62 pesanan selesai</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <p class="text-xs font-medium text-slate-500">Dana Sudah Diterima</p>
            <h3 class="font-heading text-2xl font-extrabold text-slate-900 mt-1">Rp 65.225.000</h3>
            <p class="text-[11px] text-emerald-600 mt-1 font-medium">Lunas ke rekening terdaftar</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <p class="text-xs font-medium text-slate-500">Menunggu Penyelesaian Kirim</p>
            <h3 class="font-heading text-2xl font-extrabold text-amber-600 mt-1">Rp 3.225.000</h3>
            <p class="text-[11px] text-slate-400 mt-1">2 transaksi dalam perjalanan</p>
        </div>
    </div>

    {{-- TABEL RIWAYAT PENJUALAN --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
        <div class="mb-4">
            <h3 class="font-heading text-base font-bold text-slate-900">Rincian Transaksi Penjualan</h3>
            <p class="text-xs text-slate-500 mt-0.5">Daftar transaksi yang sudah selesai maupun sedang berjalan</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 pr-4">ID Transaksi & Tanggal</th>
                        <th class="py-3 px-4">Pembeli</th>
                        <th class="py-3 px-4">Komoditas Terjual</th>
                        <th class="py-3 px-4">Nominal Diterima</th>
                        <th class="py-3 pl-4 text-right">Status Pembayaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4">
                            <strong class="block text-slate-800">#TRX-20261129-04</strong>
                            <span class="text-[11px] text-slate-400">29 Nov 2026</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700">Pasar Segar Nusantara</td>
                        <td class="py-3.5 px-4 text-slate-600">Tomat Segar Organik (100 Kg)</td>
                        <td class="py-3.5 px-4 font-bold text-[#0D4A2E]">Rp 900.000</td>
                        <td class="py-3.5 pl-4 text-right"><span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Dana Masuk</span></td>
                    </tr>
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4">
                            <strong class="block text-slate-800">#TRX-20261125-11</strong>
                            <span class="text-[11px] text-slate-400">25 Nov 2026</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700">CV Segar Makmur</td>
                        <td class="py-3.5 px-4 text-slate-600">Beras Pandan Wangi (300 Kg)</td>
                        <td class="py-3.5 px-4 font-bold text-[#0D4A2E]">Rp 4.350.000</td>
                        <td class="py-3.5 pl-4 text-right"><span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Dana Masuk</span></td>
                    </tr>
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4">
                            <strong class="block text-slate-800">#TRX-20261120-02</strong>
                            <span class="text-[11px] text-slate-400">20 Nov 2026</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700">Katering Berkah Rasa</td>
                        <td class="py-3.5 px-4 text-slate-600">Cabai Rawit Merah (40 Kg)</td>
                        <td class="py-3.5 px-4 font-bold text-[#0D4A2E]">Rp 1.400.000</td>
                        <td class="py-3.5 pl-4 text-right"><span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Dana Masuk</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection