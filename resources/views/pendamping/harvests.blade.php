@extends('layouts.dashboard')

@php
    $role = 'assistant';
    $active = 'harvests';
@endphp

@section('title', 'Kelola Panen, Stok & Harga — TaniMaju')
@section('header_title', 'Input Hasil Panen, Stok & Harga')
@section('eyebrow', 'DATA KOMODITAS PETANI BINAAN')
@section('welcome_title', 'Masukkan Panen Baru & Perbarui Stok/Harga')
@section('header_subtitle', 'Setiap penambahan data panen maupun perubahan stok dan harga petani binaan otomatis tercatat.')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- FORM INPUT DATA HASIL PANEN --}}
        <div class="lg:col-span-2 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
            <div class="mb-5">
                <h3 class="font-heading text-base font-bold text-slate-900">Input Data Hasil Panen Baru</h3>
                <p class="text-xs text-slate-500 mt-0.5">Hanya menampilkan petani yang berada dalam tanggung jawab Anda</p>
            </div>

            <form action="#" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Petani Binaan</label>
                        <select name="farmer_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                            <option value="">-- Pilih Petani --</option>
                            <option value="1">Dedi Setiawan (Desa Sukamaju)</option>
                            <option value="2">Asep Kurnia (Desa Cibiru)</option>
                            <option value="3">Suryana (Desa Cipaku)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Komoditas / Hasil Panen</label>
                        <input type="text" name="name" required placeholder="Contoh: Beras Pandan Wangi / Cabai Rawit"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah Stok</label>
                        <input type="number" name="stock" required placeholder="500"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Satuan</label>
                        <select name="unit" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                            <option value="kg">Kilogram (Kg)</option>
                            <option value="kuintal">Kuintal</option>
                            <option value="ton">Ton</option>
                            <option value="karung">Karung</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Harga per Satuan (Rp)</label>
                        <input type="number" name="price" required placeholder="14500"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Keterangan Pencatatan (Untuk Log Audit)</label>
                    <input type="text" name="audit_note" required placeholder="Contoh: Input hasil panen padi musim ini sesuai laporan Pak Dedi"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs font-semibold transition">
                        <i data-lucide="package-plus" class="w-4 h-4"></i>
                        <span>Simpan Hasil Panen</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- FORM CEPAT PERBARUI STOK & HARGA --}}
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
            <h3 class="font-heading text-base font-bold text-slate-900">Perbarui Stok & Harga</h3>
            <p class="text-xs text-slate-500 mt-0.5 mb-4">Sesuaikan stok terkini atau perubahan harga pasar</p>

            <form action="#" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Komoditas Petani</label>
                    <select name="product_id" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                        <option value="1">Cabai Merah Keriting — Asep Kurnia</option>
                        <option value="2">Beras Pandan Wangi — Dedi Setiawan</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Stok Baru (Kg)</label>
                        <input type="number" name="new_stock" value="120" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Harga Baru (Rp)</label>
                        <input type="number" name="new_price" value="32000" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alasan Perubahan</label>
                    <input type="text" name="reason" required placeholder="Contoh: Penyesuaian harga pasar pagi ini" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#E6F2EC] hover:bg-[#DCECE2] text-[#0D4A2E] text-xs font-bold transition">
                    Simpan Pembaruan Stok & Harga
                </button>
            </form>
        </div>
    </div>

    {{-- TABEL KATALOG PANEN PETANI BINAAN --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
        <div class="mb-4">
            <h3 class="font-heading text-base font-bold text-slate-900">Daftar Hasil Panen & Stok Petani Binaan</h3>
            <p class="text-xs text-slate-500 mt-0.5">Menampilkan riwayat pembaruan terakhir beserta pelaku perubahan</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 pr-4">Komoditas</th>
                        <th class="py-3 px-4">Petani Pemilik</th>
                        <th class="py-3 px-4">Stok Tersedia</th>
                        <th class="py-3 px-4">Harga Satuan</th>
                        <th class="py-3 pl-4 text-right">Pembaruan Terakhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4 font-bold text-slate-800">Beras Pandan Wangi</td>
                        <td class="py-3.5 px-4 text-slate-600">Dedi Setiawan</td>
                        <td class="py-3.5 px-4 font-semibold text-slate-800">450 Kg</td>
                        <td class="py-3.5 px-4 text-slate-600">Rp 14.500 / Kg</td>
                        <td class="py-3.5 pl-4 text-right text-[11px] text-slate-500">Rina Kartika · Hari ini, 08:45</td>
                    </tr>
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4 font-bold text-slate-800">Cabai Merah Keriting</td>
                        <td class="py-3.5 px-4 text-slate-600">Asep Kurnia</td>
                        <td class="py-3.5 px-4 font-semibold text-amber-700">80 Kg</td>
                        <td class="py-3.5 px-4 text-slate-600">Rp 32.000 / Kg</td>
                        <td class="py-3.5 pl-4 text-right text-[11px] text-slate-500">Rina Kartika · Kemarin, 16:20</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection