@extends('layouts.dashboard')

@php
    $role = 'distributor';
    $active = 'pickups';
@endphp

@section('title', 'Jadwal & Titik Kumpul — TaniMaju')
@section('header_title', 'Jadwal Penjemputan & Titik Kumpul')
@section('eyebrow', 'MANAJEMEN PENJEMPUTAN')
@section('welcome_title', 'Atur Jadwal & Lokasi Titik Kumpul Hasil Panen')
@section('header_subtitle', 'Koordinasikan waktu penjemputan dengan petani dan pendamping di setiap desa sentra panen.')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- FORM TAMBAH / ATUR JADWAL PENJEMPUTAN --}}
        <div class="lg:col-span-2 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
            <div class="mb-5">
                <h3 class="font-heading text-base font-bold text-slate-900">Jadwalkan Penjemputan Pesanan</h3>
                <p class="text-xs text-slate-500 mt-0.5">Pilih pesanan yang siap diambil dan tentukan titik kumpul serta armada</p>
            </div>

            <form action="#" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Pesanan Siap Jemput</label>
                        <select name="order_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                            <option value="1">#ORD-20261202-08 — Cabai Merah (50 Kg) · Asep Kurnia</option>
                            <option value="2">#ORD-20261202-21 — Beras Pandan Wangi (200 Kg) · Pak Budi</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Titik Kumpul (Collection Point)</label>
                        <select name="collection_point" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                            <option value="sukamaju">Posko Poktan Sri Makmur — Desa Sukamaju</option>
                            <option value="cibiru">Gudang Kumpul Cibiru — Desa Cibiru</option>
                            <option value="cipaku">Balai Tani Cipaku — Desa Cipaku</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Penjemputan</label>
                        <input type="date" name="pickup_date" value="{{ date('Y-m-d') }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Estimasi Tiba</label>
                        <input type="time" name="pickup_time" value="14:00" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Armada & Supir</label>
                        <input type="text" name="vehicle" placeholder="Pickup L300 - Kang Hendra" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs font-semibold transition">
                        <i data-lucide="calendar-check" class="w-4 h-4"></i>
                        <span>Simpan & Kirim Notifikasi ke Petani</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- DAFTAR TITIK KUMPUL AKTIF --}}
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
            <h3 class="font-heading text-base font-bold text-slate-900">Daftar Titik Kumpul Desa</h3>
            <p class="text-xs text-slate-500 mt-0.5 mb-4">Lokasi konsolidasi muatan petani</p>

            <div class="space-y-3 text-xs">
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                    <strong class="block text-slate-800">1. Posko Poktan Sri Makmur</strong>
                    <span class="block text-[11px] text-slate-500 mt-0.5">Jl. Desa Sukamaju No. 12, Kec. Kawali</span>
                    <span class="inline-block mt-1.5 text-[11px] font-semibold text-[#0D4A2E]">PIC: Rina Kartika (Pendamping)</span>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                    <strong class="block text-slate-800">2. Gudang Kumpul Cibiru</strong>
                    <span class="block text-[11px] text-slate-500 mt-0.5">Dusun Cibiru RT 03/01, Kec. Cikoneng</span>
                    <span class="inline-block mt-1.5 text-[11px] font-semibold text-[#0D4A2E]">PIC: Asep Kurnia</span>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                    <strong class="block text-slate-800">3. Balai Tani Cipaku</strong>
                    <span class="block text-[11px] text-slate-500 mt-0.5">Jl. Raya Cipaku KM 4, Kab. Ciamis</span>
                    <span class="inline-block mt-1.5 text-[11px] font-semibold text-[#0D4A2E]">PIC: Suryana</span>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL JADWAL PENJEMPUTAN TERDEKAT --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
        <div class="mb-4">
            <h3 class="font-heading text-base font-bold text-slate-900">Jadwal Penjemputan Terdekat</h3>
            <p class="text-xs text-slate-500 mt-0.5">Konfirmasi saat armada tiba dan selesai memuat hasil panen</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 pr-4">Waktu Jemput</th>
                        <th class="py-3 px-4">Titik Kumpul</th>
                        <th class="py-3 px-4">Petani & Komoditas</th>
                        <th class="py-3 px-4">Armada</th>
                        <th class="py-3 pl-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4 font-bold text-slate-800">Hari ini, 14:00 WIB</td>
                        <td class="py-3.5 px-4 text-slate-600">Gudang Kumpul Cibiru</td>
                        <td class="py-3.5 px-4 text-slate-600">Asep Kurnia · Cabai Merah (50 Kg)</td>
                        <td class="py-3.5 px-4 text-slate-600">Pickup L300 (Kang Hendra)</td>
                        <td class="py-3.5 pl-4 text-right">
                            <button type="button" class="px-3 py-1.5 rounded-lg bg-[#0D4A2E] text-white font-semibold hover:bg-[#093621] transition">Konfirmasi Muat</button>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4 font-bold text-slate-800">Besok, 08:30 WIB</td>
                        <td class="py-3.5 px-4 text-slate-600">Posko Poktan Sri Makmur</td>
                        <td class="py-3.5 px-4 text-slate-600">Pak Budi Santoso · Beras (200 Kg)</td>
                        <td class="py-3.5 px-4 text-slate-600">Engkel Box (Pak Ujang)</td>
                        <td class="py-3.5 pl-4 text-right">
                            <button type="button" class="px-3 py-1.5 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] font-semibold hover:bg-[#DCECE2] transition">Ubah Jadwal</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection