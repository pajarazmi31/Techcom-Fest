@extends('layouts.dashboard')

@php
    $role = 'buyer';
    $active = 'orders';
@endphp

@section('title', 'Nilai Hasil Panen — TaniMaju')
@section('header_title', 'Nilai Produk & Pengiriman')
@section('eyebrow', 'ULASAN PEMBELI')
@section('welcome_title', 'Beri Penilaian Kualitas Hasil Tani')
@section('header_subtitle', 'Masukan Anda membantu petani mitra menjaga kualitas panen dan membantu pembeli lain.')

@section('content')
<form action="#" method="POST" enctype="multipart/form-data" class="max-w-3xl mx-auto space-y-4">
    @csrf

    {{-- NAVIGASI KEMBALI --}}
    <div class="flex items-center justify-between gap-3">
        <a href="{{ route('pembeli.orders') }}"
            class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-600 hover:text-[#0D4A2E] transition">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Pesanan Saya</span>
        </a>
        <span class="text-xs text-slate-400">Order: <strong class="text-slate-700">#ORD-20261125-11</strong></span>
    </div>

    {{-- BANNER INSENTIF POIN TANI (ALA SHOPEE KOIN) --}}
    <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-2xl bg-amber-50 border border-amber-200/80 text-xs sm:text-sm text-slate-700">
        <div class="flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-full bg-amber-400 text-white flex items-center justify-center shrink-0 shadow-2xs">
                <i class="fa-solid fa-coins text-xs"></i>
            </div>
            <span>
                Nilai kualitas hasil panen untuk mendapatkan s.d. <strong class="text-[#0D4A2E]">250 Poin Tani!</strong>
            </span>
        </div>
        <span class="hidden sm:inline text-[11px] font-semibold text-amber-700">Berlaku s.d. 12 Des 2026</span>
    </div>

    {{-- KARTU 1: PENILAIAN KUALITAS KOMODITAS --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 shadow-2xs space-y-5">

        {{-- Info Produk Pertanian --}}
        <div class="flex items-center gap-3.5 pb-4 border-b border-slate-100">
            <div class="w-14 h-14 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-[#0D4A2E] shrink-0">
                <i class="fa-solid fa-wheat-awn text-xl"></i>
            </div>
            <div class="min-w-0">
                <h2 class="font-bold text-xs sm:text-sm text-slate-900 line-clamp-1">
                    Beras Pandan Wangi Organik — Panen Baru (Karung 50 Kg)
                </h2>
                <p class="text-[11px] text-slate-500 mt-0.5">
                    Variasi: Grade A · Kemasan Karung Laminasi (300 Kg) · Kebun Pak Budi Santoso
                </p>
            </div>
        </div>

        {{-- Rating Bintang Kualitas Produk --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <label class="block text-xs sm:text-sm font-bold text-slate-800">Nilai Kualitas Produk</label>
                <span id="productRatingLabel" class="text-[11px] font-semibold text-[#0D4A2E]">Sangat Baik (5/5)</span>
            </div>
            <div class="star-group flex items-center gap-2" data-target="product_rating" data-label="productRatingLabel">
                <input type="hidden" name="product_rating" id="product_rating" value="5">
                @for ($i = 1; $i <= 5; $i++)
                    <button type="button" data-value="{{ $i }}"
                        class="star-btn text-2xl sm:text-3xl text-amber-400 hover:scale-110 transition">
                        <i class="fa-solid fa-star"></i>
                    </button>
                @endfor
            </div>
        </div>

        {{-- Unggah Foto & Video Bukti Panen (Ala Shopee +Poin) --}}
        <div class="space-y-2">
            <div class="flex items-center justify-between text-xs">
                <span class="font-semibold text-slate-700">Tambahkan foto & video kondisi barang</span>
                <span class="font-bold text-amber-600">+150 Poin <i class="fa-solid fa-coins text-[10px]"></i></span>
            </div>

            <label for="mediaUpload"
                class="relative flex flex-col items-center justify-center p-6 border-2 border-dashed border-slate-200 hover:border-[#0D4A2E] rounded-2xl bg-slate-50/60 hover:bg-[#F3F8F5] cursor-pointer transition text-center">
                <span class="absolute -top-2.5 right-3 px-2.5 py-0.5 rounded-full bg-amber-500 text-white text-[10px] font-bold shadow-2xs">
                    Foto Karung & Sampel +100 Poin
                </span>
                <div class="w-10 h-10 rounded-full bg-white border border-slate-200 text-[#0D4A2E] flex items-center justify-center mb-2 shadow-2xs">
                    <i class="fa-solid fa-camera"></i>
                </div>
                <span class="text-xs font-semibold text-slate-700">Unggah Foto / Video Hasil Panen</span>
                <span class="text-[11px] text-slate-400 mt-1">
                    Foto timbangan, kondisi kemasan karung, atau sampel bulir beras dengan jelas.
                </span>
                <input type="file" id="mediaUpload" name="media[]" multiple accept="image/*,video/*" class="hidden">
            </label>
            <p id="filePreviewText" class="hidden text-[11px] font-medium text-[#0D4A2E]"></p>
        </div>

        {{-- Kolom Ulasan Terpandu Pertanian (Minimal 50 Karakter) --}}
        <div class="space-y-2">
            <div class="flex items-center justify-between text-xs">
                <span class="font-semibold text-slate-700">Tulis ulasan minimal 50 karakter</span>
                <span class="font-bold text-amber-600">+100 Poin <i class="fa-solid fa-coins text-[10px]"></i></span>
            </div>

            <div class="relative rounded-2xl border border-slate-200 focus-within:border-[#0D4A2E] bg-slate-50/40 p-3.5 transition">
                <textarea id="reviewText" name="review" rows="5"
                    placeholder="Kualitas panen: Bulir beras utuh, bersih, wangi pandan alami, dan tidak apek.&#10;Kesesuaian timbangan: Berat bersih sesuai pesanan 300 Kg tanpa susut berlebih.&#10;Pengemasan: Karung laminasi tebal, jahitan rapi, dan aman dari lembap.&#10;&#10;Bagikan pengalaman transaksimu untuk membantu pembeli dan petani mitra lainnya!"
                    class="w-full bg-transparent text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none resize-none leading-relaxed"></textarea>
                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-[11px]">
                    <span id="charStatus" class="text-slate-400">Minimal 50 karakter untuk bonus poin</span>
                    <span id="charCounter" class="font-semibold text-slate-500">0 karakter</span>
                </div>
            </div>
        </div>

        {{-- Opsi Sembunyikan Nama Pembeli --}}
        <label class="inline-flex items-center gap-2.5 cursor-pointer select-none pt-1">
            <input type="checkbox" name="is_anonymous" value="1"
                class="w-4 h-4 rounded border-slate-300 text-[#0D4A2E] focus:ring-[#0D4A2E]">
            <span class="text-xs text-slate-600">Sembunyikan nama perusahaan / username pada ulasan publik</span>
        </label>
    </div>

    {{-- KARTU 2: PENILAIAN PELAYANAN PETANI & KURIR LOGISTIK --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 shadow-2xs space-y-5">

        {{-- 3 Baris Rating Layanan (Ala Shopee) --}}
        <div class="space-y-3.5 pb-4 border-b border-slate-100">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs sm:text-sm font-semibold text-slate-700">Pelayanan Petani Mitra</span>
                <div class="star-group flex items-center gap-1.5" data-target="farmer_rating">
                    <input type="hidden" name="farmer_rating" id="farmer_rating" value="5">
                    @for ($i = 1; $i <= 5; $i++)
                        <button type="button" data-value="{{ $i }}" class="star-btn text-lg sm:text-xl text-amber-400 transition">
                            <i class="fa-solid fa-star"></i>
                        </button>
                    @endfor
                </div>
            </div>

            <div class="flex items-center justify-between gap-2">
                <span class="text-xs sm:text-sm font-semibold text-slate-700">Kecepatan Jasa Kirim Tani</span>
                <div class="star-group flex items-center gap-1.5" data-target="shipping_rating">
                    <input type="hidden" name="shipping_rating" id="shipping_rating" value="5">
                    @for ($i = 1; $i <= 5; $i++)
                        <button type="button" data-value="{{ $i }}" class="star-btn text-lg sm:text-xl text-amber-400 transition">
                            <i class="fa-solid fa-star"></i>
                        </button>
                    @endfor
                </div>
            </div>

            <div class="flex items-center justify-between gap-2">
                <span class="text-xs sm:text-sm font-semibold text-slate-700">Pelayanan Kurir & Bongkar Muat</span>
                <div class="star-group flex items-center gap-1.5" data-target="courier_rating">
                    <input type="hidden" name="courier_rating" id="courier_rating" value="5">
                    @for ($i = 1; $i <= 5; $i++)
                        <button type="button" data-value="{{ $i }}" class="star-btn text-lg sm:text-xl text-amber-400 transition">
                            <i class="fa-solid fa-star"></i>
                        </button>
                    @endfor
                </div>
            </div>
        </div>

        {{-- Info Driver & Quick Tags Penilaian Kurir (Ala Shopee) --}}
        <div class="space-y-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-[#E6F2EC] border border-[#DCECE2] text-[#0D4A2E] flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-truck-fast text-sm"></i>
                </div>
                <div>
                    <span class="block text-xs sm:text-sm font-bold text-slate-900">Logistik Tani Jaya</span>
                    <span class="block text-[11px] text-slate-500">Driver: Kang Dedi Supriadi · Armada Pickup</span>
                </div>
            </div>

            {{-- Tag Penilaian Cepat (Bisa diklik untuk toggle aktif) --}}
            <div class="flex flex-wrap gap-2 pt-1">
                @php
                    $tags = [
                        'Berperilaku baik & ramah',
                        'Foto bukti timbang & serah terima jelas',
                        'Muatan karung tertata rapi & aman',
                        'Mengonfirmasi jadwal kedatangan',
                        'Pengiriman tepat waktu'
                    ];
                @endphp
                @foreach ($tags as $tag)
                    <button type="button"
                        class="quick-tag px-3 py-1.5 rounded-full border border-slate-200 bg-slate-50 hover:border-[#0D4A2E] text-[11px] font-medium text-slate-600 transition">
                        {{ $tag }}
                    </button>
                @endforeach
            </div>

            {{-- Catatan Tambahan untuk Kurir --}}
            <input type="text" name="courier_note"
                placeholder="Tulis pesan atau apresiasi tambahan untuk kurir & petani di sini..."
                class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-[#0D4A2E] focus:bg-white transition">
        </div>
    </div>

    {{-- TOMBOL KIRIM PENILAIAN --}}
    <div class="pt-1 pb-4">
        <button type="submit"
            class="w-full py-3.5 rounded-2xl bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs sm:text-sm font-bold tracking-wide shadow-xs transition">
            KIRIM PENILAIAN
        </button>
    </div>

</form>

{{-- SCRIPT INTERAKTIF BINTANG, HITUNG KARAKTER, & QUICK TAGS --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ratingLabels = {
        1: 'Sangat Buruk (1/5)',
        2: 'Buruk (2/5)',
        3: 'Cukup Baik (3/5)',
        4: 'Baik (4/5)',
        5: 'Sangat Baik (5/5)'
    };

    // 1. Rating Bintang Interaktif
    document.querySelectorAll('.star-group').forEach(group => {
        const buttons = group.querySelectorAll('.star-btn');
        const hiddenInput = document.getElementById(group.dataset.target);
        const labelEl = group.dataset.label ? document.getElementById(group.dataset.label) : null;

        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                const val = parseInt(btn.dataset.value);
                hiddenInput.value = val;
                if (labelEl) labelEl.innerText = ratingLabels[val];

                buttons.forEach(b => {
                    const bVal = parseInt(b.dataset.value);
                    b.classList.toggle('text-amber-400', bVal <= val);
                    b.classList.toggle('text-slate-200', bVal > val);
                });
            });
        });
    });

    // 2. Penghitung Karakter Ulasan (Minimal 50)
    const reviewText = document.getElementById('reviewText');
    const charCounter = document.getElementById('charCounter');
    const charStatus = document.getElementById('charStatus');

    reviewText.addEventListener('input', () => {
        const len = reviewText.value.trim().length;
        charCounter.innerText = `${len} karakter`;
        if (len >= 50) {
            charStatus.innerText = 'Syarat minimal 50 karakter terpenuhi (+100 Poin)';
            charStatus.classList.remove('text-slate-400');
            charStatus.classList.add('text-[#0D4A2E]', 'font-semibold');
        } else {
            charStatus.innerText = `Kurang ${50 - len} karakter lagi untuk bonus poin`;
            charStatus.classList.add('text-slate-400');
            charStatus.classList.remove('text-[#0D4A2E]', 'font-semibold');
        }
    });

    // 3. Toggle Quick Tags Kurir
    document.querySelectorAll('.quick-tag').forEach(tag => {
        tag.addEventListener('click', () => {
            tag.classList.toggle('border-[#0D4A2E]');
            tag.classList.toggle('bg-[#E6F2EC]');
            tag.classList.toggle('text-[#0D4A2E]');
            tag.classList.toggle('font-bold');
        });
    });

    // 4. Preview Nama File Upload
    const mediaUpload = document.getElementById('mediaUpload');
    const filePreviewText = document.getElementById('filePreviewText');
    mediaUpload.addEventListener('change', () => {
        if (mediaUpload.files.length > 0) {
            filePreviewText.classList.remove('hidden');
            filePreviewText.innerText = `${mediaUpload.files.length} file bukti panen dipilih dan siap diunggah.`;
        }
    });
});
</script>
@endsection