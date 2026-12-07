@extends('layouts.dashboard')

@php
    $role = 'distributor';
    $active = 'dashboard';
@endphp

@section('title', 'Dashboard Distributor — TaniMaju')
@section('header_title', 'Ringkasan Logistik & Distribusi')
@section('eyebrow', 'RINGKASAN AKTIVITAS')
@section('welcome_title', 'Selamat datang kembali, Logistik Tani Jaya!')
@section('header_subtitle', 'Pantau jadwal penjemputan hasil panen di titik kumpul, status pengiriman aktif, dan rekap biaya armada.')

@section('header_action')
    <a href="{{ route('distributor.pickups') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs font-semibold shadow-xs transition">
        <i data-lucide="calendar-clock" class="w-4 h-4"></i>
        <span>Atur Jadwal Jemput</span>
    </a>
@endsection

@section('content')
<div class="space-y-6">
    {{-- KARTU STATISTIK --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center"><i data-lucide="map-pin" class="w-5 h-5"></i></span>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700">Hari ini</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Jadwal Penjemputan</p>
            <h3 class="font-heading text-2xl font-extrabold text-slate-900 mt-1">4 Titik</h3>
            <p class="text-[11px] text-slate-400 mt-1">Total muatan ± 780 Kg</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center"><i data-lucide="truck" class="w-5 h-5"></i></span>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-sky-50 text-sky-700">Dalam rute</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Pengiriman Berjalan</p>
            <h3 class="font-heading text-2xl font-extrabold text-slate-900 mt-1">3</h3>
            <p class="text-[11px] text-slate-400 mt-1">2 armada aktif beroperasi</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center"><i data-lucide="package-check" class="w-5 h-5"></i></span>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">98,5% tepat waktu</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Pengiriman Selesai (Bulan Ini)</p>
            <h3 class="font-heading text-2xl font-extrabold text-slate-900 mt-1">46</h3>
            <p class="text-[11px] text-slate-400 mt-1">Lengkap dengan bukti serah terima</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-[#E6F2EC] text-[#0D4A2E] flex items-center justify-center"><i data-lucide="receipt" class="w-5 h-5"></i></span>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">Terkendali</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Total Biaya Distribusi</p>
            <h3 class="font-heading text-2xl font-extrabold text-slate-900 mt-1">Rp 6,8 Jt</h3>
            <p class="text-[11px] text-slate-400 mt-1">BBM, tol, & bongkar muat</p>
        </div>
    </div>

    {{-- GRID KONTEN UTAMA --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- TABEL RUTE PENJEMPUTAN & PENGIRIMAN HARI INI --}}
        <div class="lg:col-span-2 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-heading text-base font-bold text-slate-900">Manifest Pengiriman Hari Ini</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar muatan dari titik kumpul petani menuju alamat pembeli</p>
                </div>
                <a href="{{ route('distributor.shipments') }}" class="text-xs font-semibold text-[#0D4A2E] hover:underline">Kelola pengiriman</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-3 pr-4">ID Order</th>
                            <th class="py-3 px-4">Titik Jemput → Tujuan</th>
                            <th class="py-3 px-4">Muatan</th>
                            <th class="py-3 pl-4 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 pr-4 font-bold text-slate-800">#ORD-20261202-19</td>
                            <td class="py-3.5 px-4 text-slate-600">Desa Sukamaju → Gudang CV Segar Makmur</td>
                            <td class="py-3.5 px-4 font-medium text-slate-800">Beras (150 Kg)</td>
                            <td class="py-3.5 pl-4 text-right"><span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-sky-50 text-sky-700">Dalam Perjalanan</span></td>
                        </tr>
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 pr-4 font-bold text-slate-800">#ORD-20261202-08</td>
                            <td class="py-3.5 px-4 text-slate-600">Desa Cibiru → Pasar Induk Caringin</td>
                            <td class="py-3.5 px-4 font-medium text-slate-800">Cabai Merah (50 Kg)</td>
                            <td class="py-3.5 pl-4 text-right"><span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700">Jadwal Jemput 14:00</span></td>
                        </tr>
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 pr-4 font-bold text-slate-800">#ORD-20261201-14</td>
                            <td class="py-3.5 px-4 text-slate-600">Desa Cipaku → Resto Bumbu Desa</td>
                            <td class="py-3.5 px-4 font-medium text-slate-800">Kentang (200 Kg)</td>
                            <td class="py-3.5 pl-4 text-right"><span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Terkirim</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- KARTU PENGINGAT BUKTI SERAH TERIMA --}}
        <div class="flex flex-col gap-5">
            <div class="bg-[#0D4A2E] text-white rounded-2xl p-6 shadow-xs">
                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-300">SOP PENGIRIMAN</span>
                <h3 class="font-heading text-lg font-bold mt-1.5 leading-snug">Unggah foto bukti serah terima.</h3>
                <p class="text-xs text-emerald-100/90 mt-2 leading-relaxed">
                    Pastikan timbangan di titik kumpul dan tanda terima pembeli diunggah agar pencairan dana ke petani berjalan lancar.
                </p>
                <a href="{{ route('distributor.shipments') }}" class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 rounded-xl bg-white text-[#0D4A2E] text-xs font-bold hover:bg-emerald-50 transition">
                    <span>Unggah bukti kirim</span>
                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs flex-1">
                <h3 class="font-heading text-base font-bold text-slate-900">Armada Aktif</h3>
                <p class="text-xs text-slate-500 mt-0.5 mb-4">Status kendaraan operasional hari ini</p>

                <div class="space-y-3 text-xs">
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <div>
                            <strong class="block text-slate-800">Pickup L300 · Z 8412 TA</strong>
                            <span class="text-[11px] text-slate-500">Supir: Kang Hendra · Rute Kawali</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full bg-sky-50 text-sky-700 font-semibold text-[11px]">Beroperasi</span>
                    </div>
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <div>
                            <strong class="block text-slate-800">Engkel Box · Z 9104 TB</strong>
                            <span class="text-[11px] text-slate-500">Supir: Pak Ujang · Rute Bandung</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold text-[11px]">Standby</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection