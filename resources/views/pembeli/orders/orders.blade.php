@extends('layouts.dashboard')

@php
$role = 'buyer';
$active = 'orders';
@endphp

@section('title', 'Pesanan Saya — TaniMaju')
@section('header_title', 'Pesanan Saya')
@section('eyebrow', 'TRANSAKSI PEMBELI')
@section('welcome_title', 'Riwayat & Status Pesanan Hasil Tani')
@section('header_subtitle', 'Pantau proses panen, pengemasan, hingga pengiriman dari kebun petani langsung ke lokasi Anda.')

@section('content')
<div class="max-w-4xl mx-auto space-y-4">

    {{-- TAB NAVIGASI STATUS ALA SHOPEE (Sticky & Scrollable di Mobile) --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-2xs overflow-hidden">
        <div class="flex items-center overflow-x-auto no-scrollbar border-b border-slate-100 text-xs sm:text-sm font-medium">
            <button type="button" data-filter="all"
                class="tab-btn flex-1 min-w-[95px] py-3.5 px-3 text-center border-b-2 border-[#0D4A2E] text-[#0D4A2E] font-bold transition whitespace-nowrap">
                Semua
            </button>
            <button type="button" data-filter="unpaid"
                class="tab-btn flex-1 min-w-[115px] py-3.5 px-3 text-center border-b-2 border-transparent text-slate-500 hover:text-[#0D4A2E] transition whitespace-nowrap">
                Belum Bayar
            </button>
            <button type="button" data-filter="packed"
                class="tab-btn flex-1 min-w-[125px] py-3.5 px-3 text-center border-b-2 border-transparent text-slate-500 hover:text-[#0D4A2E] transition whitespace-nowrap">
                Dipanen / Dikemas
            </button>
            <button type="button" data-filter="shipped"
                class="tab-btn flex-1 min-w-[95px] py-3.5 px-3 text-center border-b-2 border-transparent text-slate-500 hover:text-[#0D4A2E] transition whitespace-nowrap">
                Dikirim
            </button>
            <button type="button" data-filter="completed"
                class="tab-btn flex-1 min-w-[95px] py-3.5 px-3 text-center border-b-2 border-transparent text-slate-500 hover:text-[#0D4A2E] transition whitespace-nowrap">
                Selesai
            </button>
            <button type="button" data-filter="cancelled"
                class="tab-btn flex-1 min-w-[105px] py-3.5 px-3 text-center border-b-2 border-transparent text-slate-500 hover:text-[#0D4A2E] transition whitespace-nowrap">
                Dibatalkan
            </button>
        </div>

        {{-- KOLOM PENCARIAN PESANAN --}}
        <div class="p-3 bg-slate-50/70">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="orderSearch"
                    placeholder="Cari berdasarkan Nama Petani, No. Pesanan (#ORD-...), atau Nama Komoditas..."
                    class="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-[#0D4A2E] transition">
            </div>
        </div>
    </div>

    {{-- DAFTAR KARTU PESANAN --}}
    <div id="orderList" class="space-y-3.5">

        {{-- CARD 1: STATUS DIKIRIM --}}
        <div class="order-card bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-2xs transition" data-status="shipped">
            {{-- Header Toko / Petani & Status --}}
            <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#0D4A2E] text-white text-[10px] font-bold tracking-wide shrink-0">
                        <i class="fa-solid fa-seedling text-[9px]"></i> Petani Mitra
                    </span>
                    <span class="font-bold text-xs sm:text-sm text-slate-900 truncate">Kebun Pak Budi Santoso</span>
                    <span class="hidden sm:inline text-[11px] text-slate-400">· #ORD-20261202-19</span>
                </div>
                <span class="text-xs font-bold text-[#0D4A2E] shrink-0">Dikirim</span>
            </div>

            {{-- Detail Item Produk --}}
            <div class="flex gap-3.5 py-3.5 border-b border-slate-100">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center shrink-0 overflow-hidden">
                    {{-- Ganti src dengan foto komoditas asli jika tersedia --}}
                    <i class="fa-solid fa-wheat-awn text-2xl text-[#0D4A2E]"></i>
                </div>
                <div class="flex-1 min-w-0 flex flex-col justify-between">
                    <div>
                        <h3 class="font-semibold text-xs sm:text-sm text-slate-900 line-clamp-1">
                            Beras Pandan Wangi Organik — Panen Baru (Karung 50 Kg)
                        </h3>
                        <div class="flex items-center justify-between gap-2 mt-1 text-[11px] text-slate-500">
                            <span>Variasi: Grade A · Kualitas Ekspor</span>
                            <span class="font-medium text-slate-700">x3 Karung (150 Kg)</span>
                        </div>
                    </div>
                    <div class="flex items-baseline justify-end gap-2 mt-2">
                        <span class="text-[11px] text-slate-400 line-through">Rp 16.500/kg</span>
                        <span class="text-xs sm:text-sm font-bold text-slate-800">Rp 15.000/kg</span>
                    </div>
                </div>
            </div>

            {{-- Total Pembayaran (Rata Kanan ala Shopee) --}}
            <div class="flex items-center justify-end gap-2 py-3 text-xs sm:text-sm">
                <span class="text-slate-600">Total 150 Kg (3 Karung):</span>
                <strong class="text-base font-bold text-[#0D4A2E]">Rp 2.250.000</strong>
            </div>

            {{-- Banner Info Logistik Pertanian --}}
            <div class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl bg-[#F3F8F5] border border-[#DCECE2] text-[11px] sm:text-xs text-[#0D4A2E] mb-3.5">
                <div class="flex items-center gap-2 min-w-0">
                    <i class="fa-solid fa-truck-fast shrink-0"></i>
                    <span class="truncate">
                        <strong>Logistik Tani Jaya</strong> · Estimasi tiba hari ini pukul 16:30 WIB di Gudang CV Segar Makmur
                    </span>
                </div>
                <i class="fa-solid fa-chevron-right text-[10px] shrink-0"></i>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex flex-wrap items-center justify-end gap-2.5">
                <a href="{{ route('pembeli.orders.track') }}"
                    class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
                    Lacak Posisi Kurir
                </a>
                <button type="button"
                    class="px-4 py-2 rounded-xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs font-semibold transition">
                    Pesanan Diterima
                </button>
            </div>
        </div>

        {{-- CARD 2: STATUS SELESAI --}}
        <div class="order-card bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-2xs transition" data-status="completed">
            <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-amber-600 text-white text-[10px] font-bold tracking-wide shrink-0">
                        <i class="fa-solid fa-award text-[9px]"></i> Gapoktan Unggulan
                    </span>
                    <span class="font-bold text-xs sm:text-sm text-slate-900 truncate">Kebun Pak Budi Santoso</span>
                    <span class="hidden sm:inline text-[11px] text-slate-400">· #ORD-20261125-11</span>
                </div>
                <span class="text-xs font-bold text-emerald-700 shrink-0">Selesai</span>
            </div>

            <div class="flex gap-3.5 py-3.5 border-b border-slate-100">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-wheat-awn text-2xl text-[#0D4A2E]"></i>
                </div>
                <div class="flex-1 min-w-0 flex flex-col justify-between">
                    <div>
                        <h3 class="font-semibold text-xs sm:text-sm text-slate-900 line-clamp-1">
                            Beras Pandan Wangi Organik — Panen Baru (Karung 50 Kg)
                        </h3>
                        <div class="flex items-center justify-between gap-2 mt-1 text-[11px] text-slate-500">
                            <span>Variasi: Grade A · Kemasan Karung Laminasi</span>
                            <span class="font-medium text-slate-700">x6 Karung (300 Kg)</span>
                        </div>
                    </div>
                    <div class="flex items-baseline justify-end gap-2 mt-2">
                        <span class="text-[11px] text-slate-400 line-through">Rp 16.000/kg</span>
                        <span class="text-xs sm:text-sm font-bold text-slate-800">Rp 14.833/kg</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 py-3 text-xs sm:text-sm">
                <span class="text-slate-600">Total 300 Kg (6 Karung):</span>
                <strong class="text-base font-bold text-slate-900">Rp 4.450.000</strong>
            </div>

            {{-- Banner Poin / Ulasan ala Shopee --}}
            <div class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl bg-amber-50/70 border border-amber-200/70 text-[11px] sm:text-xs text-slate-700 mb-3.5">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-coins text-amber-500"></i>
                    <span>Nilai kualitas hasil panen sebelum <strong>12 Des 2026</strong> untuk dapatkan <strong class="text-[#0D4A2E]">250 Poin Tani</strong></span>
                </div>
                <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-2.5">
                <button type="button"
                    class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
                    Beli Lagi
                </button>
                <a href="{{ route('pembeli.reviews') }}"
                    class="px-4 py-2 rounded-xl border border-[#0D4A2E] bg-[#E6F2EC] hover:bg-[#DCECE2] text-[#0D4A2E] text-xs font-bold transition">
                    Nilai Produk
                </a>
            </div>
        </div>

        {{-- CARD 3: STATUS DIPANEN / DIKEMAS (Contoh Tambahan untuk Filter Tab) --}}
        <div class="order-card bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-2xs transition" data-status="packed">
            <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#0D4A2E] text-white text-[10px] font-bold tracking-wide shrink-0">
                        <i class="fa-solid fa-leaf text-[9px]"></i> Petani Sayur
                    </span>
                    <span class="font-bold text-xs sm:text-sm text-slate-900 truncate">Kelompok Tani Harapan Ciamis</span>
                    <span class="hidden sm:inline text-[11px] text-slate-400">· #ORD-20261204-03</span>
                </div>
                <span class="text-xs font-bold text-amber-600 shrink-0">Sedang Dipanen</span>
            </div>

            <div class="flex gap-3.5 py-3.5 border-b border-slate-100">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-carrot text-2xl text-amber-600"></i>
                </div>
                <div class="flex-1 min-w-0 flex flex-col justify-between">
                    <div>
                        <h3 class="font-semibold text-xs sm:text-sm text-slate-900 line-clamp-1">
                            Cabai Merah Keriting Segar Petik Pagi (Peti Kayu 25 Kg)
                        </h3>
                        <div class="flex items-center justify-between gap-2 mt-1 text-[11px] text-slate-500">
                            <span>Variasi: Sortir Super · Kadar Air Rendah</span>
                            <span class="font-medium text-slate-700">x2 Peti (50 Kg)</span>
                        </div>
                    </div>
                    <div class="flex items-baseline justify-end gap-2 mt-2">
                        <span class="text-xs sm:text-sm font-bold text-slate-800">Rp 32.000/kg</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 py-3 text-xs sm:text-sm">
                <span class="text-slate-600">Total 50 Kg (2 Peti):</span>
                <strong class="text-base font-bold text-[#0D4A2E]">Rp 1.600.000</strong>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-2.5">
                <button type="button"
                    class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
                    Hubungi Petani
                </button>
                <button type="button"
                    class="px-4 py-2 rounded-xl bg-slate-100 text-slate-500 text-xs font-semibold cursor-default">
                    Menunggu Pengiriman
                </button>
            </div>
        </div>

    </div>

    {{-- EMPTY STATE JIKA TAB KOSONG --}}
    <div id="emptyState" class="hidden bg-white border border-slate-200/80 rounded-2xl p-10 text-center">
        <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
            <i class="fa-solid fa-basket-shopping text-lg"></i>
        </div>
        <p class="text-sm font-semibold text-slate-800">Belum ada pesanan pada kategori ini</p>
        <p class="text-xs text-slate-500 mt-1">Pesanan hasil panen Anda akan muncul di sini sesuai status transaksi.</p>
    </div>

</div>

{{-- SCRIPT INTERAKTIF FILTER TAB & PENCARIAN --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tabBtns = document.querySelectorAll('.tab-btn');
        const cards = document.querySelectorAll('.order-card');
        const searchInput = document.getElementById('orderSearch');
        const emptyState = document.getElementById('emptyState');
        let currentFilter = 'all';

        function filterOrders() {
            const keyword = searchInput.value.toLowerCase().trim();
            let visibleCount = 0;

            cards.forEach(card => {
                const status = card.dataset.status;
                const text = card.innerText.toLowerCase();
                const matchTab = currentFilter === 'all' || status === currentFilter;
                const matchSearch = text.includes(keyword);

                if (matchTab && matchSearch) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            emptyState.classList.toggle('hidden', visibleCount > 0);
        }

        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                tabBtns.forEach(b => {
                    b.classList.remove('border-[#0D4A2E]', 'text-[#0D4A2E]', 'font-bold');
                    b.classList.add('border-transparent', 'text-slate-500');
                });
                btn.classList.remove('border-transparent', 'text-slate-500');
                btn.classList.add('border-[#0D4A2E]', 'text-[#0D4A2E]', 'font-bold');

                currentFilter = btn.dataset.filter;
                filterOrders();
            });
        });

        searchInput.addEventListener('input', filterOrders);
    });
</script>
@endsection