@extends('layouts.dashboard')

@php
    $role = 'distributor';
    $active = 'shipments';
@endphp

@section('title', 'Pengiriman & Bukti — TaniMaju')
@section('header_title', 'Status Pengiriman & Bukti Serah Terima')
@section('eyebrow', 'PELACAKAN LOGISTIK')
@section('welcome_title', 'Perbarui Status Kirim & Unggah Bukti Serah Terima')
@section('header_subtitle', 'Dokumentasikan kondisi muatan saat diterima pembeli sebagai bukti transaksi sah.')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- FORM UNGGAH BUKTI SERAH TERIMA --}}
        <div class="lg:col-span-2 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
            <div class="mb-5">
                <h3 class="font-heading text-base font-bold text-slate-900">Form Konfirmasi Tiba & Bukti Serah Terima</h3>
                <p class="text-xs text-slate-500 mt-0.5">Unggah foto barang di lokasi pembeli dan nama penerima barang</p>
            </div>

            <form action="#" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Pengiriman Aktif</label>
                        <select name="shipment_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                            <option value="1">#ORD-20261202-19 — Beras 150 Kg → CV Segar Makmur</option>
                            <option value="2">#ORD-20261202-08 — Cabai 50 Kg → Pasar Induk Caringin</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Penerima di Lokasi</label>
                        <input type="text" name="receiver_name" required placeholder="Contoh: Bpk. Agus (Kepala Gudang)"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Berat Aktual Diterima (Kg)</label>
                        <input type="number" name="actual_weight" value="150" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Bukti Serah Terima</label>
                        <input type="file" name="proof_photo" accept="image/*" required
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[#E6F2EC] file:text-[#0D4A2E] file:font-semibold">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Kondisi Barang</label>
                    <input type="text" name="delivery_notes" placeholder="Contoh: 3 karung diterima dalam keadaan utuh dan kering"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs font-semibold transition">
                        <i data-lucide="upload-cloud" class="w-4 h-4"></i>
                        <span>Selesaikan Pengiriman & Simpan Bukti</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- STATUS PENGIRIMAN BERJALAN --}}
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs">
            <h3 class="font-heading text-base font-bold text-slate-900">Tracking Pengiriman Aktif</h3>
            <p class="text-xs text-slate-500 mt-0.5 mb-4">Pembaruan posisi armada saat ini</p>

            <div class="space-y-4 text-xs">
                <div class="p-3.5 rounded-xl bg-sky-50/70 border border-sky-100">
                    <div class="flex justify-between font-bold text-slate-800 mb-1">
                        <span>#ORD-20261202-19</span>
                        <span class="text-sky-700">Menuju Tujuan</span>
                    </div>
                    <p class="text-slate-600">Beras Pandan Wangi (150 Kg)</p>
                    <p class="text-[11px] text-slate-500 mt-1">Berangkat dari Sukamaju pukul 10:15 WIB · Estimasi tiba 16:30 WIB</p>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="flex justify-between font-bold text-slate-800 mb-1">
                        <span>#ORD-20261201-14</span>
                        <span class="text-emerald-700">Selesai</span>
                    </div>
                    <p class="text-slate-600">Kentang Granola (200 Kg)</p>
                    <p class="text-[11px] text-slate-500 mt-1">Diterima oleh Ibu Sari (Resto Bumbu Desa) · Bukti foto terlampir</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection