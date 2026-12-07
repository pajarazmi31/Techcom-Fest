@extends('layouts.dashboard')

@php
    $role = 'assistant';
    $active = 'farmers';
@endphp

@section('title', 'Petani Binaan & Akun — TaniMaju')
@section('header_title', 'Petani Binaan & Pembuatan Akun')
@section('eyebrow', 'MANAJEMEN PETANI BINAAN')
@section('welcome_title', 'Kelola Akun & Bimbing Operasional Website')
@section('header_subtitle', 'Bantu petani membuat akun baru serta bimbing cara mengoperasikan website TaniMaju.')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- FORM BANTU BUAT AKUN PETANI --}}
        <div class="lg:col-span-2 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
            <div class="mb-5">
                <h3 class="font-heading text-base font-bold text-slate-900">Bantu Pembuatan Akun Petani Baru</h3>
                <p class="text-xs text-slate-500 mt-0.5">Akun yang dibuat otomatis terhubung ke daftar binaan tanggung jawab Anda</p>
            </div>

            <form action="#" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap Petani</label>
                        <input type="text" name="name" required placeholder="Contoh: Pak Dedi Setiawan"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor HP / WhatsApp</label>
                        <input type="text" name="phone" required placeholder="0812xxxxxxxx"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Login</label>
                        <input type="email" name="email" required placeholder="dedi.petani@tanimaju.id"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Desa & Kelompok Tani</label>
                        <input type="text" name="village" required placeholder="Desa Sukamaju - Poktan Makmur"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi Awal</label>
                        <input type="text" name="password" value="TaniMaju2026" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs font-mono focus:outline-none focus:border-[#0D4A2E]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Luas & Komoditas Utama Lahan</label>
                        <input type="text" name="land_info" placeholder="1.2 Ha · Padi & Sayuran"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs font-semibold transition">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                        <span>Daftarkan Akun Petani</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- PANDUAN BANTU OPERASIONAL WEBSITE --}}
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs flex flex-col justify-between">
            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] text-[11px] font-bold">
                    <i data-lucide="monitor-play" class="w-3.5 h-3.5"></i> Bantuan Operasional Web
                </span>
                <h3 class="font-heading text-base font-bold text-slate-900 mt-3">Checklist Bimbingan Penggunaan Website</h3>
                <p class="text-xs text-slate-500 mt-1 mb-4">Gunakan daftar ini saat mendampingi petani mengoperasikan aplikasi:</p>

                <ul class="space-y-3 text-xs text-slate-600">
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#0D4A2E] shrink-0 mt-0.5"></i>
                        <span>Ajarkan cara login menggunakan email/nomor HP dan menyimpan sandi di browser HP.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#0D4A2E] shrink-0 mt-0.5"></i>
                        <span>Tunjukkan menu <strong>Hasil Panen & Stok</strong> untuk melihat jumlah stok yang tampil ke pembeli.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#0D4A2E] shrink-0 mt-0.5"></i>
                        <span>Simulasikan cara membaca notifikasi <strong>Pesanan Masuk</strong> dan status pembayaran.</span>
                    </li>
                </ul>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100">
                <p class="text-[11px] text-slate-400">
                    Catatan: Anda hanya dapat mengubah profil petani yang terdaftar di bawah binaan Anda.
                </p>
            </div>
        </div>
    </div>

    {{-- DAFTAR PETANI BINAAN --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <div>
                <h3 class="font-heading text-base font-bold text-slate-900">Daftar Petani Binaan Anda (24 Petani)</h3>
                <p class="text-xs text-slate-500 mt-0.5">Klik "Bantu Kelola" untuk memperbarui data profil atau sesi bimbingan web</p>
            </div>
            <input type="text" placeholder="Cari nama petani atau desa..." class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs w-full sm:w-64 focus:outline-none focus:border-[#0D4A2E]">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 pr-4">Nama & Kontak</th>
                        <th class="py-3 px-4">Desa / Kelompok Tani</th>
                        <th class="py-3 px-4">Operasional Web</th>
                        <th class="py-3 px-4">Status Akun</th>
                        <th class="py-3 pl-4 text-right">Aksi Pendamping</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4">
                            <strong class="block text-slate-800">Dedi Setiawan</strong>
                            <span class="text-[11px] text-slate-400">0812-3456-7890</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">Desa Sukamaju · Poktan Makmur</td>
                        <td class="py-3.5 px-4 text-emerald-700 font-medium">Mandiri mengoperasikan web</td>
                        <td class="py-3.5 px-4"><span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Aktif</span></td>
                        <td class="py-3.5 pl-4 text-right">
                            <button type="button" class="px-3 py-1.5 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] font-semibold hover:bg-[#DCECE2] transition">Bantu Kelola</button>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4">
                            <strong class="block text-slate-800">Asep Kurnia</strong>
                            <span class="text-[11px] text-slate-400">0857-9988-1122</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">Desa Cibiru · Poktan Harapan</td>
                        <td class="py-3.5 px-4 text-amber-700 font-medium">Perlu bantuan input & order</td>
                        <td class="py-3.5 px-4"><span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700">Perlu Bimbingan</span></td>
                        <td class="py-3.5 pl-4 text-right">
                            <button type="button" class="px-3 py-1.5 rounded-lg bg-[#E6F2EC] text-[#0D4A2E] font-semibold hover:bg-[#DCECE2] transition">Bantu Kelola</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection