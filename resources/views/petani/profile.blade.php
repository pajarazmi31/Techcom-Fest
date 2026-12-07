@extends('layouts.dashboard')

@php
    $role = 'farmer';
    $active = 'profile';
@endphp

@section('title', 'Profil & Info Lahan — TaniMaju')
@section('header_title', 'Profil Petani & Informasi Lahan')
@section('eyebrow', 'IDENTITAS & LOKASI KEBUN')
@section('welcome_title', 'Kelola Profil & Data Lahan Pertanian')
@section('header_subtitle', 'Informasi profil dan lahan yang lengkap meningkatkan kepercayaan pembeli dan mempermudah penjemputan hasil panen.')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- FORM PROFIL PETANI --}}
        <div class="lg:col-span-2 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
            <div class="mb-5">
                <h3 class="font-heading text-base font-bold text-slate-900">Informasi Pribadi & Kelompok Tani</h3>
                <p class="text-xs text-slate-500 mt-0.5">Data ini akan tampil pada halaman direktori petani untuk pembeli</p>
            </div>

            <form action="#" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap Petani</label>
                        <input type="text" name="name" value="Pak Budi Santoso" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor WhatsApp Aktif</label>
                        <input type="text" name="phone" value="0812-3456-7890" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kelompok Tani (Poktan)</label>
                        <input type="text" name="farmer_group" value="Poktan Sri Makmur"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Pengalaman Bertani (Tahun)</label>
                        <input type="number" name="experience_years" value="12"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Lengkap / Titik Jemput Hasil Panen</label>
                    <textarea name="address" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">Dusun Sukamaju RT 02/RW 04, Desa Sukamaju, Kec. Kawali, Kab. Ciamis</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tentang Kebun & Metode Budidaya</label>
                    <textarea name="bio" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">Mengelola lahan sawah irigasi dan kebun hortikultura dengan penggunaan pupuk organik kompos untuk menjaga kualitas hasil panen.</textarea>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs font-semibold transition">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Simpan Perubahan Profil</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- TAMBAH / RINGKASAN LAHAN PERTANIAN --}}
        <div class="space-y-5">
            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
                <h3 class="font-heading text-base font-bold text-slate-900">Tambah Data Lahan Baru</h3>
                <p class="text-xs text-slate-500 mt-0.5 mb-4">Catat petak lahan yang Anda kelola</p>

                <form action="#" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Blok / Lahan</label>
                        <input type="text" name="land_name" placeholder="Contoh: Sawah Blok Cibiru" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Luas Lahan (Ha)</label>
                            <input type="text" name="area" placeholder="0.75" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Lahan</label>
                            <select name="land_type" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                                <option>Sawah Irigasi</option>
                                <option>Kebun / Tegalan</option>
                                <option>Greenhouse</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Komoditas Utama</label>
                        <input type="text" name="main_crop" placeholder="Padi Pandan Wangi" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#E6F2EC] hover:bg-[#DCECE2] text-[#0D4A2E] text-xs font-bold transition">
                        + Tambah Data Lahan
                    </button>
                </form>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
                <h3 class="font-heading text-sm font-bold text-slate-900 mb-3">Lahan Terdaftar (2 Petak)</h3>
                <div class="space-y-2.5 text-xs">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="flex justify-between font-bold text-slate-800">
                            <span>Sawah Blok Timur</span>
                            <span class="text-[#0D4A2E]">1,0 Ha</span>
                        </div>
                        <span class="text-[11px] text-slate-500">Sawah Irigasi · Padi Pandan Wangi</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="flex justify-between font-bold text-slate-800">
                            <span>Kebun Sayur Sukamaju</span>
                            <span class="text-[#0D4A2E]">0,5 Ha</span>
                        </div>
                        <span class="text-[11px] text-slate-500">Tegalan · Cabai Rawit & Tomat</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection