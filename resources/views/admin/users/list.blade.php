@extends('layouts.dashboard', ['role' => 'admin', 'active' => 'users'])

@php
    $roleMeta = [
        'semua' => [
            'title' => 'Semua Akun Pengguna',
            'subtitle' => 'Daftar seluruh pengguna terdaftar di ekosistem TaniMaju.',
            'detail_label' => 'Info Utama',
        ],
        'petani' => [
            'title' => 'Daftar Akun Petani',
            'subtitle' => 'Kelola data petani mitra, lokasi lahan, dan status verifikasi.',
            'detail_label' => 'Komoditas & Lahan',
        ],
        'pembeli' => [
            'title' => 'Daftar Akun Pembeli',
            'subtitle' => 'Kelola akun konsumen individu maupun mitra bisnis B2B.',
            'detail_label' => 'Kategori Pembeli',
        ],
        'distributor' => [
            'title' => 'Daftar Akun Distributor',
            'subtitle' => 'Kelola mitra logistik, armada pengiriman, dan pengepul grosir.',
            'detail_label' => 'Wilayah Distribusi',
        ],
        'pendamping' => [
            'title' => 'Daftar Akun Pendamping',
            'subtitle' => 'Kelola penyuluh dan pendamping lapangan per kecamatan.',
            'detail_label' => 'Wilayah Binaan',
        ],
    ];

    $currentMeta = $roleMeta[$role] ?? $roleMeta['semua'];

    // Contoh data statis (nantinya tinggal diganti dengan query Eloquent dari Controller)
    $dummyUsers = [
        ['id' => 'USR-001', 'name' => 'Dedi Setiawan', 'email' => 'dedi.tani@gmail.com', 'phone' => '0812-3456-7890', 'role' => 'petani', 'detail' => 'Cabai & Tomat · 1,5 Ha', 'joined' => '12 Nov 2026', 'status' => 'Aktif'],
        ['id' => 'USR-002', 'name' => 'Siti Aminah', 'email' => 'siti.aminah@gmail.com', 'phone' => '0857-9911-2233', 'role' => 'petani', 'detail' => 'Padi Organik · 2,0 Ha', 'joined' => '15 Nov 2026', 'status' => 'Menunggu'],
        ['id' => 'USR-003', 'name' => 'PT Segar Nusantara', 'email' => 'procurement@segarnusantara.id', 'phone' => '021-8899-1122', 'role' => 'pembeli', 'detail' => 'Mitra B2B / Restoran', 'joined' => '03 Okt 2026', 'status' => 'Aktif'],
        ['id' => 'USR-004', 'name' => 'Rina Marlina', 'email' => 'rina.marlina@yahoo.com', 'phone' => '0813-4455-6677', 'role' => 'pembeli', 'detail' => 'Konsumen Rumah Tangga', 'joined' => '21 Nov 2026', 'status' => 'Aktif'],
        ['id' => 'USR-005', 'name' => 'CV Logistik Tani Jaya', 'email' => 'ops@tanijayalogistik.co.id', 'phone' => '0811-2233-4455', 'role' => 'distributor', 'detail' => 'Jawa Barat & Jabodetabek', 'joined' => '19 Sep 2026', 'status' => 'Aktif'],
        ['id' => 'USR-006', 'name' => 'Hendra Kusuma, S.P.', 'email' => 'hendra.penyuluh@tanimaju.id', 'phone' => '0821-7788-9900', 'role' => 'pendamping', 'detail' => 'Kec. Kawali & Panjalu', 'joined' => '01 Agu 2026', 'status' => 'Aktif'],
        ['id' => 'USR-007', 'name' => 'Asep Sunandar', 'email' => 'asep.kebun@gmail.com', 'phone' => '0852-1122-3344', 'role' => 'petani', 'detail' => 'Bawang Merah · 0,8 Ha', 'joined' => '28 Nov 2026', 'status' => 'Nonaktif'],
    ];

    $filteredUsers = $role === 'semua' 
        ? $dummyUsers 
        : array_filter($dummyUsers, fn($u) => $u['role'] === $role);
@endphp

@section('title', $currentMeta['title'] . ' — TaniMaju')
@section('header_title', $currentMeta['title'])
@section('welcome_title', $currentMeta['title'])
@section('header_subtitle', $currentMeta['subtitle'])

@section('header_action')
    <div class="flex items-center gap-2.5">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold px-3.5 py-2.5 rounded-xl transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali</span>
        </a>
        <a href="#" class="inline-flex items-center gap-2 bg-[#0D4A2E] hover:bg-[#093621] text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl transition shadow-xs">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah {{ $role === 'semua' ? 'pengguna' : $role }}</span>
        </a>
    </div>
@endsection

@section('content')
{{-- TAB NAVIGASI CEPAT ANTAR ROLE --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div class="inline-flex flex-wrap gap-1.5 bg-white p-1.5 rounded-2xl border border-slate-200/80 shadow-2xs">
        @foreach (['semua' => 'Semua (1.284)', 'petani' => 'Petani (412)', 'pembeli' => 'Pembeli (710)', 'distributor' => 'Distributor (135)', 'pendamping' => 'Pendamping (27)'] as $key => $label)
            <a href="{{ route('admin.users.list', $key) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $role === $key ? 'bg-[#0D4A2E] text-white shadow-2xs' : 'text-slate-600 hover:bg-slate-100' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Kolom Pencarian & Filter Status --}}
    <div class="flex items-center gap-2.5 w-full sm:w-auto">
        <div class="relative flex-1 sm:w-64">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            <input type="text" id="searchUserInput" placeholder="Cari nama, email, atau HP..."
                   class="w-full pl-9 pr-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:border-[#0D4A2E]">
        </div>
        <select id="statusFilterSelect" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-700 font-medium focus:outline-none focus:border-[#0D4A2E]">
            <option value="all">Semua Status</option>
            <option value="Aktif">Aktif</option>
            <option value="Menunggu">Menunggu</option>
            <option value="Nonaktif">Nonaktif</option>
        </select>
    </div>
</div>

{{-- TABEL DAFTAR AKUN --}}
<div class="bg-white border border-slate-200/80 rounded-2xl shadow-2xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm" id="usersTable">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50/70 text-slate-500 text-[11px] font-bold uppercase tracking-wider">
                    <th class="py-3.5 px-5">Pengguna</th>
                    <th class="py-3.5 px-4">Kontak</th>
                    @if($role === 'semua')
                        <th class="py-3.5 px-4">Role</th>
                    @endif
                    <th class="py-3.5 px-4">{{ $currentMeta['detail_label'] }}</th>
                    <th class="py-3.5 px-4">Bergabung</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($filteredUsers as $user)
                    <tr class="hover:bg-slate-50/80 transition user-row" data-status="{{ $user['status'] }}">
                        <td class="py-3.5 px-5">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-[#E6F2EC] text-[#0D4A2E] font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($user['name'], 0, 2)) }}
                                </div>
                                <div>
                                    <div class="font-bold text-slate-900 user-name">{{ $user['name'] }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $user['id'] }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="text-slate-700 text-xs font-medium user-email">{{ $user['email'] }}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">{{ $user['phone'] }}</div>
                        </td>
                        @if($role === 'semua')
                            <td class="py-3.5 px-4">
                                <span class="capitalize px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700">
                                    {{ $user['role'] }}
                                </span>
                            </td>
                        @endif
                        <td class="py-3.5 px-4 text-xs text-slate-600 font-medium">
                            {{ $user['detail'] }}
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-500">
                            {{ $user['joined'] }}
                        </td>
                        <td class="py-3.5 px-4">
                            @if ($user['status'] === 'Aktif')
                                <span class="bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-lg text-xs font-semibold">Aktif</span>
                            @elseif ($user['status'] === 'Menunggu')
                                <span class="bg-amber-100 text-amber-800 px-2.5 py-1 rounded-lg text-xs font-semibold">Menunggu</span>
                            @else
                                <span class="bg-rose-100 text-rose-800 px-2.5 py-1 rounded-lg text-xs font-semibold">Nonaktif</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-5 text-right">
                            <div class="inline-flex items-center gap-1">
                                <a href="#" title="Detail Akun" class="p-1.5 text-slate-500 hover:text-[#0D4A2E] hover:bg-[#E6F2EC] rounded-lg transition">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="#" title="Edit Akun" class="p-1.5 text-slate-500 hover:text-amber-700 hover:bg-amber-50 rounded-lg transition">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-sm text-slate-400">
                            Belum ada data akun untuk role ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchUserInput');
    const statusFilter = document.getElementById('statusFilterSelect');
    const rows = document.querySelectorAll('.user-row');

    function filterTable() {
        const keyword = searchInput.value.toLowerCase();
        const status = statusFilter.value;

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            const rowStatus = row.getAttribute('data-status');
            const matchKeyword = text.includes(keyword);
            const matchStatus = status === 'all' || rowStatus === status;

            row.style.display = (matchKeyword && matchStatus) ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterTable);
    statusFilter.addEventListener('change', filterTable);
});
</script>
@endpush