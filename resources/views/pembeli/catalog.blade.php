@extends('layouts.dashboard')

@php
    $role = 'buyer';
    $active = 'catalog';
@endphp

@section('title', 'Katalog Hasil Tani — TaniMaju')
@section('header_title', 'Katalog Hasil Tani')
@section('eyebrow', 'BELANJA LANGSUNG DARI PETANI')
@section('welcome_title', 'Produk Pertanian Unggulan')
@section('header_subtitle', 'Hasil panen segar langsung dari petani lokal pilihan dengan harga transparan dan stok terupdate.')

@section('header_action')
    <a href="{{ route('pembeli.orders') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs font-semibold shadow-xs transition">
        <i data-lucide="shopping-bag" class="w-4 h-4"></i>
        <span>Pesanan Saya (2 Aktif)</span>
    </a>
@endsection

@section('content')
<div x-data="{
    selectedCategory: 'semua',
    searchQuery: '',
    orderModal: false,
    selectedProduct: { name: '', farmer: '', village: '', price: 0, unit: 'kg', stock: 0, minOrder: 1 },
    orderQty: 10,
    openOrder(product) {
        this.selectedProduct = product;
        this.orderQty = product.minOrder;
        this.orderModal = true;
    }
}" class="space-y-6">

    {{-- BAR PENCARIAN & FILTER KATEGORI --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex flex-wrap gap-2">
            <button type="button" @click="selectedCategory = 'semua'"
                :class="selectedCategory === 'semua' ? 'bg-[#0D4A2E] text-white' : 'bg-slate-50 text-slate-600 hover:bg-slate-100'"
                class="px-3.5 py-2 rounded-xl text-xs font-semibold transition cursor-pointer">
                Semua Komoditas
            </button>
            <button type="button" @click="selectedCategory = 'beras'"
                :class="selectedCategory === 'beras' ? 'bg-[#0D4A2E] text-white' : 'bg-slate-50 text-slate-600 hover:bg-slate-100'"
                class="px-3.5 py-2 rounded-xl text-xs font-semibold transition cursor-pointer">
                Beras & Padi
            </button>
            <button type="button" @click="selectedCategory = 'cabai'"
                :class="selectedCategory === 'cabai' ? 'bg-[#0D4A2E] text-white' : 'bg-slate-50 text-slate-600 hover:bg-slate-100'"
                class="px-3.5 py-2 rounded-xl text-xs font-semibold transition cursor-pointer">
                Cabai & Bumbu
            </button>
            <button type="button" @click="selectedCategory = 'sayuran'"
                :class="selectedCategory === 'sayuran' ? 'bg-[#0D4A2E] text-white' : 'bg-slate-50 text-slate-600 hover:bg-slate-100'"
                class="px-3.5 py-2 rounded-xl text-xs font-semibold transition cursor-pointer">
                Sayuran & Jagung
            </button>
            <button type="button" @click="selectedCategory = 'buah'"
                :class="selectedCategory === 'buah' ? 'bg-[#0D4A2E] text-white' : 'bg-slate-50 text-slate-600 hover:bg-slate-100'"
                class="px-3.5 py-2 rounded-xl text-xs font-semibold transition cursor-pointer">
                Buah & Kopi
            </button>
        </div>

        <div class="relative w-full md:w-64">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            <input type="text" x-model="searchQuery" placeholder="Cari komoditas atau daerah..."
                class="w-full pl-9 pr-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
        </div>
    </div>

    {{-- GRID KATALOG PRODUK (DESAIN MINIMALIS ALA LANDING PAGE TANIMAJU) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-4">

        {{-- PRODUK 1: CABAI MERAH KERITING --}}
        <div x-show="(selectedCategory === 'semua' || selectedCategory === 'cabai') && ('cabai merah keriting kawali ciamis asep kurnia'.includes(searchQuery.toLowerCase()))"
            class="bg-white border border-slate-200/90 rounded-2xl p-3 shadow-2xs flex flex-col justify-between hover:border-[#0D4A2E]/40 hover:shadow-sm transition group">
            <div>
                {{-- Foto Produk Persegi --}}
                <div class="aspect-square w-full rounded-xl overflow-hidden bg-slate-100 mb-3">
                    <img src="https://images.unsplash.com/photo-1588252303782-cb80119abd6d?auto=format&fit=crop&w=500&q=80"
                        alt="Cabai Merah Keriting"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>

                {{-- Nama Komoditas --}}
                <h3 class="font-bold text-sm text-slate-900 line-clamp-1" title="Cabai Merah Keriting">
                    Cabai Merah Keriting
                </h3>

                {{-- Satuan & Stok --}}
                <p class="text-[11px] text-slate-400 mt-0.5">
                    1 kg • Stok 120 kg
                </p>

                {{-- Lokasi Asal Petani --}}
                <div class="flex items-center gap-1 text-[11px] text-slate-400 mt-1.5">
                    <i data-lucide="map-pin" class="w-3 h-3 shrink-0 text-slate-400"></i>
                    <span class="truncate">Kawali, Ciamis</span>
                </div>

                {{-- Harga & Harga Coret --}}
                <div class="flex items-baseline gap-1.5 mt-2.5">
                    <strong class="text-sm font-extrabold text-slate-900">Rp38.000</strong>
                    <span class="text-[11px] text-slate-400 line-through">Rp45.000</span>
                </div>

                {{-- Persentase Diskon --}}
                <span class="block text-[11px] font-bold text-[#0D4A2E] mt-0.5">16% OFF</span>
            </div>

            {{-- Tombol Aksi --}}
            <button type="button"
                @click="openOrder({ name: 'Cabai Merah Keriting', farmer: 'Asep Kurnia', village: 'Kawali, Ciamis', price: 38000, unit: 'kg', stock: 120, minOrder: 5 })"
                class="mt-3.5 w-full py-2 px-3 rounded-xl border border-slate-200 hover:border-[#0D4A2E] hover:bg-[#F3F8F5] text-slate-800 hover:text-[#0D4A2E] text-xs font-semibold flex items-center justify-center gap-1.5 transition cursor-pointer">
                <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                <span>Pesan Produk</span>
            </button>
        </div>

        {{-- PRODUK 2: BERAS PANDAN WANGI --}}
        <div x-show="(selectedCategory === 'semua' || selectedCategory === 'beras') && ('beras pandan wangi singaparna tasikmalaya pak budi santoso'.includes(searchQuery.toLowerCase()))"
            class="bg-white border border-slate-200/90 rounded-2xl p-3 shadow-2xs flex flex-col justify-between hover:border-[#0D4A2E]/40 hover:shadow-sm transition group">
            <div>
                <div class="aspect-square w-full rounded-xl overflow-hidden bg-slate-100 mb-3">
                    <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=500&q=80"
                        alt="Beras Pandan Wangi"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>

                <h3 class="font-bold text-sm text-slate-900 line-clamp-1" title="Beras Pandan Wangi">
                    Beras Pandan Wangi
                </h3>

                <p class="text-[11px] text-slate-400 mt-0.5">
                    1 kg • Stok 500 kg
                </p>

                <div class="flex items-center gap-1 text-[11px] text-slate-400 mt-1.5">
                    <i data-lucide="map-pin" class="w-3 h-3 shrink-0 text-slate-400"></i>
                    <span class="truncate">Singaparna, Tasikmalaya</span>
                </div>

                <div class="flex items-baseline gap-1.5 mt-2.5">
                    <strong class="text-sm font-extrabold text-slate-900">Rp14.500</strong>
                    <span class="text-[11px] text-slate-400 line-through">Rp16.500</span>
                </div>

                <span class="block text-[11px] font-bold text-[#0D4A2E] mt-0.5">12% OFF</span>
            </div>

            <button type="button"
                @click="openOrder({ name: 'Beras Pandan Wangi', farmer: 'Pak Budi Santoso', village: 'Singaparna, Tasikmalaya', price: 14500, unit: 'kg', stock: 500, minOrder: 10 })"
                class="mt-3.5 w-full py-2 px-3 rounded-xl border border-slate-200 hover:border-[#0D4A2E] hover:bg-[#F3F8F5] text-slate-800 hover:text-[#0D4A2E] text-xs font-semibold flex items-center justify-center gap-1.5 transition cursor-pointer">
                <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                <span>Pesan Produk</span>
            </button>
        </div>

        {{-- PRODUK 3: JAGUNG MANIS SEGAR --}}
        <div x-show="(selectedCategory === 'semua' || selectedCategory === 'sayuran') && ('jagung manis segar bayongbong garut'.includes(searchQuery.toLowerCase()))"
            class="bg-white border border-slate-200/90 rounded-2xl p-3 shadow-2xs flex flex-col justify-between hover:border-[#0D4A2E]/40 hover:shadow-sm transition group">
            <div>
                <div class="aspect-square w-full rounded-xl overflow-hidden bg-slate-100 mb-3">
                    <img src="https://images.unsplash.com/photo-1551754655-cd27e38d2076?auto=format&fit=crop&w=500&q=80"
                        alt="Jagung Manis Segar"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>

                <h3 class="font-bold text-sm text-slate-900 line-clamp-1" title="Jagung Manis Segar">
                    Jagung Manis Segar
                </h3>

                <p class="text-[11px] text-slate-400 mt-0.5">
                    1 kg • Stok 300 kg
                </p>

                <div class="flex items-center gap-1 text-[11px] text-slate-400 mt-1.5">
                    <i data-lucide="map-pin" class="w-3 h-3 shrink-0 text-slate-400"></i>
                    <span class="truncate">Bayongbong, Garut</span>
                </div>

                <div class="flex items-baseline gap-1.5 mt-2.5">
                    <strong class="text-sm font-extrabold text-slate-900">Rp8.500</strong>
                    <span class="text-[11px] text-slate-400 line-through">Rp10.000</span>
                </div>

                <span class="block text-[11px] font-bold text-[#0D4A2E] mt-0.5">15% OFF</span>
            </div>

            <button type="button"
                @click="openOrder({ name: 'Jagung Manis Segar', farmer: 'Kelompok Tani Garut', village: 'Bayongbong, Garut', price: 8500, unit: 'kg', stock: 300, minOrder: 10 })"
                class="mt-3.5 w-full py-2 px-3 rounded-xl border border-slate-200 hover:border-[#0D4A2E] hover:bg-[#F3F8F5] text-slate-800 hover:text-[#0D4A2E] text-xs font-semibold flex items-center justify-center gap-1.5 transition cursor-pointer">
                <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                <span>Pesan Produk</span>
            </button>
        </div>

        {{-- PRODUK 4: BROKOLI / SAYURAN ORGANIK --}}
        <div x-show="(selectedCategory === 'semua' || selectedCategory === 'sayuran') && ('brokoli hijau organik lembang bandung barat'.includes(searchQuery.toLowerCase()))"
            class="bg-white border border-slate-200/90 rounded-2xl p-3 shadow-2xs flex flex-col justify-between hover:border-[#0D4A2E]/40 hover:shadow-sm transition group">
            <div>
                <div class="aspect-square w-full rounded-xl overflow-hidden bg-slate-100 mb-3">
                    <img src="https://images.unsplash.com/photo-1459411621453-7b03977f4bfc?auto=format&fit=crop&w=500&q=80"
                        alt="Brokoli Hijau Organik"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>

                <h3 class="font-bold text-sm text-slate-900 line-clamp-1" title="Brokoli Hijau Organik">
                    Brokoli Hijau Organik
                </h3>

                <p class="text-[11px] text-slate-400 mt-0.5">
                    1 kg • Stok 85 kg
                </p>

                <div class="flex items-center gap-1 text-[11px] text-slate-400 mt-1.5">
                    <i data-lucide="map-pin" class="w-3 h-3 shrink-0 text-slate-400"></i>
                    <span class="truncate">Lembang, Bandung Barat</span>
                </div>

                <div class="flex items-baseline gap-1.5 mt-2.5">
                    <strong class="text-sm font-extrabold text-slate-900">Rp26.000</strong>
                    <span class="text-[11px] text-slate-400 line-through">Rp32.000</span>
                </div>

                <span class="block text-[11px] font-bold text-[#0D4A2E] mt-0.5">19% OFF</span>
            </div>

            <button type="button"
                @click="openOrder({ name: 'Brokoli Hijau Organik', farmer: 'Tani Lembang Asri', village: 'Lembang, Bandung Barat', price: 26000, unit: 'kg', stock: 85, minOrder: 5 })"
                class="mt-3.5 w-full py-2 px-3 rounded-xl border border-slate-200 hover:border-[#0D4A2E] hover:bg-[#F3F8F5] text-slate-800 hover:text-[#0D4A2E] text-xs font-semibold flex items-center justify-center gap-1.5 transition cursor-pointer">
                <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                <span>Pesan Produk</span>
            </button>
        </div>

        {{-- PRODUK 5: JERUK SIAM MADU --}}
        <div x-show="(selectedCategory === 'semua' || selectedCategory === 'buah') && ('jeruk siam madu cilimus kuningan'.includes(searchQuery.toLowerCase()))"
            class="bg-white border border-slate-200/90 rounded-2xl p-3 shadow-2xs flex flex-col justify-between hover:border-[#0D4A2E]/40 hover:shadow-sm transition group">
            <div>
                <div class="aspect-square w-full rounded-xl overflow-hidden bg-slate-100 mb-3">
                    <img src="https://images.unsplash.com/photo-1547514701-42782101795e?auto=format&fit=crop&w=500&q=80"
                        alt="Jeruk Siam Madu"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>

                <h3 class="font-bold text-sm text-slate-900 line-clamp-1" title="Jeruk Siam Madu">
                    Jeruk Siam Madu
                </h3>

                <p class="text-[11px] text-slate-400 mt-0.5">
                    1 kg • Stok 200 kg
                </p>

                <div class="flex items-center gap-1 text-[11px] text-slate-400 mt-1.5">
                    <i data-lucide="map-pin" class="w-3 h-3 shrink-0 text-slate-400"></i>
                    <span class="truncate">Cilimus, Kuningan</span>
                </div>

                <div class="flex items-baseline gap-1.5 mt-2.5">
                    <strong class="text-sm font-extrabold text-slate-900">Rp18.000</strong>
                    <span class="text-[11px] text-slate-400 line-through">Rp22.000</span>
                </div>

                <span class="block text-[11px] font-bold text-[#0D4A2E] mt-0.5">18% OFF</span>
            </div>

            <button type="button"
                @click="openOrder({ name: 'Jeruk Siam Madu', farmer: 'Kebun Jeruk Ciremai', village: 'Cilimus, Kuningan', price: 18000, unit: 'kg', stock: 200, minOrder: 10 })"
                class="mt-3.5 w-full py-2 px-3 rounded-xl border border-slate-200 hover:border-[#0D4A2E] hover:bg-[#F3F8F5] text-slate-800 hover:text-[#0D4A2E] text-xs font-semibold flex items-center justify-center gap-1.5 transition cursor-pointer">
                <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                <span>Pesan Produk</span>
            </button>
        </div>

        {{-- PRODUK 6: KOPI ROBUSTA PETIK MERAH --}}
        <div x-show="(selectedCategory === 'semua' || selectedCategory === 'buah') && ('kopi robusta petik merah cisayong tasikmalaya'.includes(searchQuery.toLowerCase()))"
            class="bg-white border border-slate-200/90 rounded-2xl p-3 shadow-2xs flex flex-col justify-between hover:border-[#0D4A2E]/40 hover:shadow-sm transition group">
            <div>
                <div class="aspect-square w-full rounded-xl overflow-hidden bg-slate-100 mb-3">
                    <img src="https://images.unsplash.com/photo-1559525839-b184a4d698c7?auto=format&fit=crop&w=500&q=80"
                        alt="Kopi Robusta Petik Merah"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>

                <h3 class="font-bold text-sm text-slate-900 line-clamp-1" title="Kopi Robusta Petik Merah">
                    Kopi Robusta Petik Merah
                </h3>

                <p class="text-[11px] text-slate-400 mt-0.5">
                    1 kg • Stok 75 kg
                </p>

                <div class="flex items-center gap-1 text-[11px] text-slate-400 mt-1.5">
                    <i data-lucide="map-pin" class="w-3 h-3 shrink-0 text-slate-400"></i>
                    <span class="truncate">Cisayong, Tasikmalaya</span>
                </div>

                <div class="flex items-baseline gap-1.5 mt-2.5">
                    <strong class="text-sm font-extrabold text-slate-900">Rp65.000</strong>
                    <span class="text-[11px] text-slate-400 line-through">Rp75.000</span>
                </div>

                <span class="block text-[11px] font-bold text-[#0D4A2E] mt-0.5">13% OFF</span>
            </div>

            <button type="button"
                @click="openOrder({ name: 'Kopi Robusta Petik Merah', farmer: 'Kopi Galunggung', village: 'Cisayong, Tasikmalaya', price: 65000, unit: 'kg', stock: 75, minOrder: 2 })"
                class="mt-3.5 w-full py-2 px-3 rounded-xl border border-slate-200 hover:border-[#0D4A2E] hover:bg-[#F3F8F5] text-slate-800 hover:text-[#0D4A2E] text-xs font-semibold flex items-center justify-center gap-1.5 transition cursor-pointer">
                <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                <span>Pesan Produk</span>
            </button>
        </div>

    </div>

    {{-- MODAL BUAT PESANAN --}}
    <div x-show="orderModal" x-transition class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-50 flex items-center justify-center p-4" style="display: none;">
        <div @click.outside="orderModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-heading text-base font-bold text-slate-900">Buat Pesanan Hasil Tani</h3>
                <button type="button" @click="orderModal = false" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="p-3.5 rounded-xl bg-[#F4F7F5] border border-slate-200/60 mb-4 text-xs">
                <strong class="block text-sm text-slate-900" x-text="selectedProduct.name"></strong>
                <span class="text-slate-500" x-text="selectedProduct.farmer + ' · ' + selectedProduct.village"></span>
                <div class="mt-2 font-bold text-[#0D4A2E]" x-text="'Rp ' + selectedProduct.price.toLocaleString('id-ID') + ' / ' + selectedProduct.unit"></div>
            </div>

            <form action="#" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah Pembelian (<span x-text="selectedProduct.unit"></span>)</label>
                    <input type="number" name="quantity" x-model="orderQty" :min="selectedProduct.minOrder" :max="selectedProduct.stock" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#0D4A2E]">
                    <span class="text-[11px] text-slate-400 mt-1 block" x-text="'Minimal pembelian: ' + selectedProduct.minOrder + ' ' + selectedProduct.unit + ' · Stok maksimal: ' + selectedProduct.stock + ' ' + selectedProduct.unit"></span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Tujuan Pengiriman</label>
                    <textarea name="delivery_address" rows="2" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs">Gudang CV Segar Makmur, Jl. Raya Kawali No. 45, Ciamis</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan untuk Petani / Kurir</label>
                    <input type="text" name="notes" placeholder="Contoh: Mohon dikemas rapi per 50 Kg"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs">
                </div>

                <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-100 flex items-center justify-between text-xs">
                    <span class="font-medium text-slate-700">Estimasi Subtotal Produk</span>
                    <strong class="font-heading text-base font-extrabold text-[#0D4A2E]" x-text="'Rp ' + (orderQty * selectedProduct.price).toLocaleString('id-ID')"></strong>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="orderModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs font-semibold transition">
                        Kirim Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection