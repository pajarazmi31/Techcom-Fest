@extends('layouts.dashboard')

@php
    $role = 'farmer';
    $active = 'assistance';
@endphp

@section('title', 'Bantuan Pendamping — TaniMaju')
@section('header_title', 'Bantuan Pendamping Petani')
@section('eyebrow', 'LAYANAN PENDAMPINGAN')
@section('welcome_title', 'Minta Bantuan Pendamping Lapangan Anda')
@section('header_subtitle', 'Pendamping siap membantu Anda memperbarui data panen, memahami pesanan masuk, maupun cara memakai website.')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- FORM KIRIM PERMINTAAN BANTUAN --}}
        <div class="lg:col-span-2 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
            <div class="mb-5">
                <h3 class="font-heading text-base font-bold text-slate-900">Buat Permintaan Bantuan Baru</h3>
                <p class="text-xs text-slate-500 mt-0.5">Pesan Anda akan langsung diteruskan ke pendamping wilayah Anda (Rina Kartika)</p>
            </div>

            <form action="#" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Bantuan yang Dibutuhkan</label>
                    <select name="help_type" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                        <option value="input_panen">Bantu masukkan data hasil panen / ubah stok & harga</option>
                        <option value="paham_pesanan">Bantu jelaskan rincian pesanan masuk</option>
                        <option value="dampingi_transaksi">Dampingi proses transaksi & serah terima barang</option>
                        <option value="operasional_web">Bantu cara menggunakan fitur website</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Pesan / Keterangan Singkat</label>
                    <textarea name="message" rows="3" required placeholder="Contoh: Bu Rina, tolong bantu perbarui stok beras saya jadi 500 Kg dan jelaskan pesanan dari CV Segar Makmur."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]"></textarea>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs font-semibold transition">
                        <i data-lucide="send" class="w-4 h-4"></i>
                        <span>Kirim Permintaan Bantuan</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- PROFIL PENDAMPING YANG BERTUGAS --}}
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">PENDAMPING WILAYAH ANDA</span>
                <div class="flex items-center gap-3 mt-3 mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-[#DCECE2] text-[#0D4A2E] flex items-center justify-center font-bold text-sm">
                        RK
                    </div>
                    <div>
                        <h3 class="font-heading text-base font-bold text-slate-900">Rina Kartika</h3>
                        <p class="text-xs text-slate-500">Pendamping Desa Sukamaju</p>
                    </div>
                </div>

                <div class="space-y-2.5 text-xs text-slate-600 p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="flex items-center gap-2">
                        <i data-lucide="phone" class="w-4 h-4 text-[#0D4A2E]"></i>
                        <span>0813-2244-5566 (WhatsApp)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i data-lucide="clock" class="w-4 h-4 text-[#0D4A2E]"></i>
                        <span>Senin – Sabtu, 07:30 – 17:00 WIB</span>
                    </div>
                </div>
            </div>

            <a href="https://wa.me/6281322445566" target="_blank" class="mt-5 w-full py-2.5 rounded-xl bg-[#E6F2EC] hover:bg-[#DCECE2] text-[#0D4A2E] text-xs font-bold flex items-center justify-center gap-2 transition">
                <i data-lucide="message-circle" class="w-4 h-4"></i>
                <span>Hubungi Langsung via WhatsApp</span>
            </a>
        </div>
    </div>

    {{-- RIWAYAT BANTUAN PENDAMPING --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
        <div class="mb-4">
            <h3 class="font-heading text-base font-bold text-slate-900">Riwayat Permintaan & Catatan Bantuan</h3>
            <p class="text-xs text-slate-500 mt-0.5">Rekam jejak bantuan yang pernah diberikan oleh pendamping Anda</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 pr-4">Tanggal</th>
                        <th class="py-3 px-4">Jenis Bantuan</th>
                        <th class="py-3 px-4">Tindakan Pendamping</th>
                        <th class="py-3 pl-4 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4 text-slate-500">02 Des 2026</td>
                        <td class="py-3.5 px-4 font-bold text-slate-800">Pembaruan Stok Panen</td>
                        <td class="py-3.5 px-4 text-slate-600">Memperbarui stok Beras Pandan Wangi menjadi 500 Kg</td>
                        <td class="py-3.5 pl-4 text-right"><span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Selesai</span></td>
                    </tr>
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 pr-4 text-slate-500">28 Nov 2026</td>
                        <td class="py-3.5 px-4 font-bold text-slate-800">Pendampingan Transaksi</td>
                        <td class="py-3.5 px-4 text-slate-600">Mendampingi penimbangan & serah terima 300 Kg beras ke CV Segar Makmur</td>
                        <td class="py-3.5 pl-4 text-right"><span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Selesai</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection