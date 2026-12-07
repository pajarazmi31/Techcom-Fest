@extends('layouts.dashboard')

@php
    $role = 'distributor';
    $active = 'costs';
@endphp

@section('title', 'Biaya Distribusi — TaniMaju')
@section('header_title', 'Pencatatan & Rekap Biaya Distribusi')
@section('eyebrow', 'OPERASIONAL LOGISTIK')
@section('welcome_title', 'Kelola Biaya Pengiriman & Operasional Armada')
@section('header_subtitle', 'Catat pengeluaran BBM, retribusi pasar, ongkos bongkar muat, serta tagihan ongkos kirim per pesanan.')

@section('header_action')
    <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
        <i data-lucide="printer" class="w-4 h-4"></i>
        <span>Cetak Laporan Biaya</span>
    </button>
@endsection

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- FORM CATAT BIAYA DISTRIBUSI --}}
        <div class="lg:col-span-2 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
            <div class="mb-5">
                <h3 class="font-heading text-base font-bold text-slate-900">Catat Pengeluaran Distribusi Baru</h3>
                <p class="text-xs text-slate-500 mt-0.5">Hubungkan biaya operasional dengan ID pesanan terkait untuk transparansi</p>
            </div>

            <form action="#" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">ID Pesanan Terkait</label>
                        <select name="order_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs">
                            <option value="1">#ORD-20261202-19 (Sukamaju - Ciamis)</option>
                            <option value="2">#ORD-20261202-08 (Cibiru - Bandung)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Biaya</label>
                        <select name="cost_type" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs">
                            <option value="bbm">Bahan Bakar (BBM)</option>
                            <option value="tol_retribusi">Tol & Retribusi Pasar</option>
                            <option value="bongkar_muat">Upah Bongkar Muat</option>
                            <option value="perawatan">Perawatan Armada</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nominal Biaya (Rp)</label>
                        <input type="number" name="amount" required placeholder="150000"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Keterangan Rincian</label>
                    <input type="text" name="notes" required placeholder="Contoh: Isi solar 20 liter rute Kawali - Bandung"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs">
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs font-semibold transition">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                        <span>Simpan Biaya Distribusi</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- RINGKASAN BIAYA BULAN INI --}}
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs flex flex-col justify-between">
            <div>
                <h3 class="font-heading text-base font-bold text-slate-900">Ringkasan Biaya Bulan Ini</h3>
                <p class="text-xs text-slate-500 mt-0.5 mb-4">Desember 2026</p>

                <div class="space-y-3 text-xs">
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-600">Bahan Bakar (BBM)</span>
                        <strong class="text-slate-800">Rp 3.850.000</strong>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-600">Tol & Retribusi</span>
                        <strong class="text-slate-800">Rp 1.450.000</strong>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-600">Upah Bongkar Muat</span>
                        <strong class="text-slate-800">Rp 1.500.000</strong>
                    </div>
                </div>
            </div>

            <div class="mt-4 p-3.5 rounded-xl bg-[#E6F2EC] flex items-center justify-between">
                <span class="text-xs font-bold text-[#0D4A2E]">Total Pengeluaran</span>
                <strong class="font-heading text-base font-extrabold text-[#0D4A2E]">Rp 6.800.000</strong>
            </div>
        </div>
    </div>

    {{-- TABEL RIWAYAT BIAYA DISTRIBUSI --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
        <div class="mb-4">
            <h3 class="font-heading text-base font-bold text-slate-900">Riwayat Pencatatan Biaya Distribusi</h3>
            <p class="text-xs text-slate-500 mt-0.5">Daftar biaya operasional pengiriman per transaksi</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 pr-4">Tanggal</th>
                        <th class="py-3 px-4">ID Pesanan</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Keterangan</th>
                        <th class="py-3 pl-4 text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4 text-slate-500">02 Des 2026</td>
                        <td class="py-3.5 px-4 font-bold text-slate-800">#ORD-20261202-19</td>
                        <td class="py-3.5 px-4"><span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold text-[11px]">BBM</span></td>
                        <td class="py-3.5 px-4 text-slate-600">Solar rute Sukamaju — Gudang CV Segar Makmur</td>
                        <td class="py-3.5 pl-4 text-right font-bold text-slate-900">Rp 120.000</td>
                    </tr>
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4 text-slate-500">01 Des 2026</td>
                        <td class="py-3.5 px-4 font-bold text-slate-800">#ORD-20261201-14</td>
                        <td class="py-3.5 px-4"><span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold text-[11px]">Bongkar Muat</span></td>
                        <td class="py-3.5 px-4 text-slate-600">Upah muat 200 Kg kentang di Balai Tani Cipaku</td>
                        <td class="py-3.5 pl-4 text-right font-bold text-slate-900">Rp 80.000</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection