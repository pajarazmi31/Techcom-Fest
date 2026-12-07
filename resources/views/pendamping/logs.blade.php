@extends('layouts.dashboard')

@php
    $role = 'assistant';
    $active = 'logs';
@endphp

@section('title', 'Log Perubahan Data — TaniMaju')
@section('header_title', 'Log Perubahan Data & Aktivitas Pendampingan')
@section('eyebrow', 'REKAM JEJAK AUDIT')
@section('welcome_title', 'Riwayat Perubahan Data Petani Binaan')
@section('header_subtitle', 'Setiap pembuatan akun, pembaruan stok/harga, dan pendampingan transaksi tercatat secara permanen.')

@section('content')
<div class="space-y-6">
    {{-- FORM TAMBAH CATATAN PENDAMPINGAN MANUAL (MISAL: PELATIHAN WEB / TRANSAKSI) --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
        <div class="mb-4">
            <h3 class="font-heading text-base font-bold text-slate-900">Catat Aktivitas Pendampingan Lapangan</h3>
            <p class="text-xs text-slate-500 mt-0.5">Dokumentasikan bantuan penggunaan website atau pendampingan negosiasi/transaksi</p>
        </div>

        <form action="#" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Petani Binaan</label>
                <select name="farmer_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs">
                    <option value="1">Dedi Setiawan</option>
                    <option value="2">Asep Kurnia</option>
                    <option value="3">Suryana</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Bantuan</label>
                <select name="category" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs">
                    <option value="operasional_web">Bantuan Operasional Website</option>
                    <option value="transaksi">Pendampingan Transaksi</option>
                    <option value="lainnya">Kunjungan & Verifikasi Lahan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Keterangan Kegiatan</label>
                <input type="text" name="note" required placeholder="Contoh: Melatih cek pesanan masuk di HP"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs">
            </div>
            <div>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs font-semibold transition">
                    Simpan ke Log
                </button>
            </div>
        </form>
    </div>

    {{-- TABEL AUDIT LOG --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <div>
                <h3 class="font-heading text-base font-bold text-slate-900">Riwayat Perubahan Data & Aktivitas</h3>
                <p class="text-xs text-slate-500 mt-0.5">Rekam jejak otomatis untuk transparansi antara Pendamping, Petani, dan Admin</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-600 text-[11px] font-semibold">
                <i data-lucide="lock" class="w-3.5 h-3.5"></i> Log bersifat permanen
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 pr-4">Waktu</th>
                        <th class="py-3 px-4">Petani Binaan</th>
                        <th class="py-3 px-4">Jenis Aksi</th>
                        <th class="py-3 px-4">Detail Perubahan (Sebelum → Sesudah)</th>
                        <th class="py-3 pl-4 text-right">Oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4 text-slate-500 whitespace-nowrap">02 Des 2026, 09:30</td>
                        <td class="py-3.5 px-4 font-bold text-slate-800">Dedi Setiawan</td>
                        <td class="py-3.5 px-4"><span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-semibold text-[11px]">Update Stok</span></td>
                        <td class="py-3.5 px-4 text-slate-600">Beras Pandan Wangi: <strong>500 Kg → 450 Kg</strong> (Penyesuaian fisik gudang)</td>
                        <td class="py-3.5 pl-4 text-right text-slate-600 font-medium">Rina Kartika</td>
                    </tr>
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4 text-slate-500 whitespace-nowrap">02 Des 2026, 08:15</td>
                        <td class="py-3.5 px-4 font-bold text-slate-800">Asep Kurnia</td>
                        <td class="py-3.5 px-4"><span class="px-2 py-0.5 rounded-md bg-sky-50 text-sky-700 font-semibold text-[11px]">Operasional Web</span></td>
                        <td class="py-3.5 px-4 text-slate-600">Membimbing cara login & membaca rincian pesanan #ORD-20261202-08</td>
                        <td class="py-3.5 pl-4 text-right text-slate-600 font-medium">Rina Kartika</td>
                    </tr>
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4 text-slate-500 whitespace-nowrap">01 Des 2026, 14:10</td>
                        <td class="py-3.5 px-4 font-bold text-slate-800">Suryana</td>
                        <td class="py-3.5 px-4"><span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 font-semibold text-[11px]">Buat Akun</span></td>
                        <td class="py-3.5 px-4 text-slate-600">Mendaftarkan akun petani baru & menetapkan ke binaan Rina Kartika</td>
                        <td class="py-3.5 pl-4 text-right text-slate-600 font-medium">Rina Kartika</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection