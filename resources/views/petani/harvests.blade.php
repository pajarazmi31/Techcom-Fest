@extends('layouts.dashboard')

@php
    $role = 'farmer';
    $active = 'harvests';
@endphp

@section('title', 'Hasil Panen & Stok — TaniMaju')
@section('header_title', 'Kelola Hasil Panen & Stok')
@section('eyebrow', 'KATALOG HASIL TANI')
@section('welcome_title', 'Tambah Hasil Panen & Perbarui Ketersediaan Stok')
@section('header_subtitle', 'Atur harga jual langsung dari kebun dan pastikan jumlah stok selalu sesuai kondisi fisik.')

@section('content')
<div class="space-y-6">
    {{-- FORM TAMBAH HASIL PANEN BARU --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
        <div class="mb-5">
            <h3 class="font-heading text-base font-bold text-slate-900">Tambah Produk Hasil Panen Baru</h3>
            <p class="text-xs text-slate-500 mt-0.5">Produk yang disimpan akan langsung muncul di katalog pembeli TaniMaju</p>
        </div>

        <form action="#" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Hasil Panen</label>
                    <input type="text" name="name" required placeholder="Contoh: Beras Pandan Wangi"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Komoditas</label>
                    <select name="category" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                        <option value="beras">Beras & Padi-padian</option>
                        <option value="sayuran">Sayuran Segar</option>
                        <option value="cabai">Cabai & Bumbu Dapur</option>
                        <option value="buah">Buah-buahan</option>
                        <option value="umbi">Umbi-umbian</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Panen</label>
                    <input type="date" name="harvest_date" value="{{ date('Y-m-d') }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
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
                        <option value="ikat">Ikat / Karung</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Harga per Satuan (Rp)</label>
                    <input type="number" name="price" required placeholder="14500"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Minimal Pembelian</label>
                    <input type="number" name="min_order" value="10" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Kualitas Hasil Panen</label>
                <input type="text" name="description" placeholder="Contoh: Beras baru giling, pulen alami tanpa pemutih, kadar air 14%"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs font-semibold transition">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    <span>Publikasikan Hasil Panen</span>
                </button>
            </div>
        </form>
    </div>

    {{-- TABEL DAFTAR HASIL PANEN & STOK --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <div>
                <h3 class="font-heading text-base font-bold text-slate-900">Daftar Hasil Panen Saya</h3>
                <p class="text-xs text-slate-500 mt-0.5">Ubah stok atau harga kapan saja jika terjadi perubahan di lapangan</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 pr-4">Komoditas</th>
                        <th class="py-3 px-4">Tanggal Panen</th>
                        <th class="py-3 px-4">Stok Tersedia</th>
                        <th class="py-3 px-4">Harga Jual</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 pl-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4">
                            <strong class="block text-slate-800">Beras Pandan Wangi</strong>
                            <span class="text-[11px] text-slate-400">Min. beli 10 Kg</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">28 Nov 2026</td>
                        <td class="py-3.5 px-4 font-bold text-slate-800">500 Kg</td>
                        <td class="py-3.5 px-4 font-semibold text-[#0D4A2E]">Rp 14.500 / Kg</td>
                        <td class="py-3.5 px-4"><span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Tersedia</span></td>
                        <td class="py-3.5 pl-4 text-right">
                            <button type="button" class="px-3 py-1.5 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] font-semibold hover:bg-[#DCECE2] transition">Edit Stok/Harga</button>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4">
                            <strong class="block text-slate-800">Cabai Rawit Merah</strong>
                            <span class="text-[11px] text-slate-400">Min. beli 5 Kg</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">01 Des 2026</td>
                        <td class="py-3.5 px-4 font-bold text-amber-700">30 Kg</td>
                        <td class="py-3.5 px-4 font-semibold text-[#0D4A2E]">Rp 35.000 / Kg</td>
                        <td class="py-3.5 px-4"><span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700">Stok Menipis</span></td>
                        <td class="py-3.5 pl-4 text-right">
                            <button type="button" class="px-3 py-1.5 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] font-semibold hover:bg-[#DCECE2] transition">Edit Stok/Harga</button>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4">
                            <strong class="block text-slate-800">Tomat Segar Organik</strong>
                            <span class="text-[11px] text-slate-400">Min. beli 10 Kg</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">30 Nov 2026</td>
                        <td class="py-3.5 px-4 font-bold text-slate-800">300 Kg</td>
                        <td class="py-3.5 px-4 font-semibold text-[#0D4A2E]">Rp 9.000 / Kg</td>
                        <td class="py-3.5 px-4"><span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Tersedia</span></td>
                        <td class="py-3.5 pl-4 text-right">
                            <button type="button" class="px-3 py-1.5 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] font-semibold hover:bg-[#DCECE2] transition">Edit Stok/Harga</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection