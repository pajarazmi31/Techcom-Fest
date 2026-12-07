@extends('layouts.dashboard')

@php
    $role = 'assistant';
    $active = 'dashboard';
@endphp

@section('title', 'Ringkasan Pendamping — TaniMaju')
@section('header_title', 'Ringkasan Pendampingan')
@section('eyebrow', 'RINGKASAN AKTIVITAS')
@section('welcome_title', 'Dampingi petani, tumbuhkan peluang.')
@section('header_subtitle', 'Pantau petani binaan, pembaruan hasil panen, serta pendampingan transaksi dalam wilayah tanggung jawab Anda.')

@section('header_action')
    <a href="{{ route('pendamping.farmers') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs font-semibold shadow-xs transition">
        <i data-lucide="user-plus" class="w-4 h-4"></i>
        <span>Daftarkan Petani Baru</span>
    </a>
@endsection

@section('content')
<div class="space-y-6">
    {{-- KARTU STATISTIK --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </span>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">+3 bulan ini</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Petani Binaan (Tanggung Jawab)</p>
            <h3 class="font-heading text-2xl font-extrabold text-slate-900 mt-1">24</h3>
            <p class="text-[11px] text-slate-400 mt-1">Hanya petani wilayah binaan Anda</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                    <i data-lucide="wheat" class="w-5 h-5"></i>
                </span>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">+12 update</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Data Panen & Stok Diperbarui</p>
            <h3 class="font-heading text-2xl font-extrabold text-slate-900 mt-1">18</h3>
            <p class="text-[11px] text-slate-400 mt-1">Tercatat otomatis di audit log</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i data-lucide="handshake" class="w-5 h-5"></i>
                </span>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700">Perlu respon</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Pesanan Butuh Pendampingan</p>
            <h3 class="font-heading text-2xl font-extrabold text-slate-900 mt-1">4</h3>
            <p class="text-[11px] text-slate-400 mt-1">Menunggu penjelasan ke petani</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center">
                    <i data-lucide="laptop-minimal-check" class="w-5 h-5"></i>
                </span>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">87% mandiri</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Bantuan Operasional Web</p>
            <h3 class="font-heading text-2xl font-extrabold text-slate-900 mt-1">21 / 24</h3>
            <p class="text-[11px] text-slate-400 mt-1">Petani sudah paham pakai aplikasi</p>
        </div>
    </div>

    {{-- GRID KONTEN UTAMA --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- KIRI: TABEL PETANI BINAAN TERBARU --}}
        <div class="lg:col-span-2 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-heading text-base font-bold text-slate-900">Petani Binaan dalam Tanggung Jawab Anda</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Akses terbatas hanya pada petani yang ditugaskan kepada Anda</p>
                </div>
                <a href="{{ route('pendamping.farmers') }}" class="text-xs font-semibold text-[#0D4A2E] hover:underline">Lihat semua</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-3 pr-4">Nama Petani</th>
                            <th class="py-3 px-4">Desa / Poktan</th>
                            <th class="py-3 px-4">Kemampuan Web</th>
                            <th class="py-3 pl-4 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 pr-4 font-bold text-slate-800">Dedi Setiawan</td>
                            <td class="py-3.5 px-4 text-slate-600">Desa Sukamaju</td>
                            <td class="py-3.5 px-4 text-slate-600">Sudah Mandiri</td>
                            <td class="py-3.5 pl-4 text-right">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Aktif</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 pr-4 font-bold text-slate-800">Asep Kurnia</td>
                            <td class="py-3.5 px-4 text-slate-600">Desa Cibiru</td>
                            <td class="py-3.5 px-4 text-slate-600">Butuh Bantuan Order</td>
                            <td class="py-3.5 pl-4 text-right">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700">Perlu Dampingi</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 pr-4 font-bold text-slate-800">Suryana</td>
                            <td class="py-3.5 px-4 text-slate-600">Desa Cipaku</td>
                            <td class="py-3.5 px-4 text-slate-600">Akun Baru Dibuatkan</td>
                            <td class="py-3.5 pl-4 text-right">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-sky-50 text-sky-700">Orientasi Web</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- KANAN: KARTU PENGINGAT & TUGAS --}}
        <div class="flex flex-col gap-5">
            <div class="bg-[#0D4A2E] text-white rounded-2xl p-6 shadow-xs">
                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-300">KEBIJAKAN & AUDIT</span>
                <h3 class="font-heading text-lg font-bold mt-1.5 leading-snug">Setiap perubahan data tercatat otomatis.</h3>
                <p class="text-xs text-emerald-100/90 mt-2 leading-relaxed">
                    Anda hanya dapat mengelola data petani binaan Anda. Pembaruan stok, harga, dan pesanan akan masuk ke riwayat log.
                </p>
                <a href="{{ route('pendamping.logs') }}" class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 rounded-xl bg-white text-[#0D4A2E] text-xs font-bold hover:bg-emerald-50 transition">
                    <span>Lihat log perubahan</span>
                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs flex-1">
                <h3 class="font-heading text-base font-bold text-slate-900">Tindak Lanjut Hari Ini</h3>
                <p class="text-xs text-slate-500 mt-0.5 mb-4">Prioritas pendampingan lapangan</p>

                <div class="space-y-3">
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="w-8 h-8 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                        </span>
                        <div class="min-w-0 flex-1">
                            <strong class="block text-xs font-bold text-slate-800">Jelaskan Pesanan Cabai 50 Kg</strong>
                            <span class="block text-[11px] text-slate-500 mt-0.5">Pak Asep Kurnia · Desa Cibiru</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="w-8 h-8 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="monitor-smartphone" class="w-4 h-4"></i>
                        </span>
                        <div class="min-w-0 flex-1">
                            <strong class="block text-xs font-bold text-slate-800">Latih Cara Cek Stok di HP</strong>
                            <span class="block text-[11px] text-slate-500 mt-0.5">Pak Suryana · Desa Cipaku</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection