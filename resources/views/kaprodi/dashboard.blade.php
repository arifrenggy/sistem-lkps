@extends('layouts.app')

@section('title', 'Dashboard Ketua Program Studi - Sistem Pendalaman Infokom')

@section('content')
@php
    $initials = collect(explode(' ', trim($user->name ?? 'KP')))
        ->filter()
        ->take(2)
        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');
    $initials = $initials ?: 'KP';

    $formattedDana = ($stats['total_dana_juta'] ?? 0) >= 1000000
        ? 'Rp ' . number_format(($stats['total_dana_juta'] ?? 0) / 1000000, 2) . ' Miliar'
        : 'Rp ' . number_format($stats['total_dana_juta'] ?? 0, 1) . ' Jt';

    $activeMenuKey = request()->query('menu', 'ringkasan');
    $activeDosenModul = request()->query('dosen_modul', 'SEMUA');
    $selectedSubTable = request()->query('sub_tabel', '2.A.1');
    $activeTsFilter = request()->query('ts_filter', '');

    $isRingkasan = $activeMenuKey === 'ringkasan';
    $isKelolaData = $activeMenuKey === 'kelola_data';
    $isRekapDosen = $activeMenuKey === 'rekap_dosen';
    $isKelolaAkun = $activeMenuKey === 'kelola_akun';

    $tahunBerjalan = (int) date('Y');
    $selectedTsYear = (int) request()->query('ts_year', $tahunBerjalan);

    $dosenSubMenus = [
        '1.A.4' => 'Beban Kerja / EWMP',
        '3.A.2' => 'Penelitian DTPR & Hibah',
        '3.A.3' => 'Pengembangan DTPR',
        '3.C.2' => 'Publikasi Penelitian',
        '3.C.3' => 'Perolehan HKI Penelitian',
        '4.A.2' => 'PkM DTPR & Hibah',
        '4.C.2' => 'Diseminasi Hasil PkM',
        '4.C.3' => 'Perolehan HKI PkM',
    ];

    $mhsCollection = $mahasiswaUsers ?? collect();
    $stafUserCollection = $stafUsers ?? collect();
    $dosenList = $dosenUsers ?? collect();

    $uploadedProdiSubmissions = $prodiSubmissions ?? collect();
    if ($activeTsFilter) {
        $uploadedProdiSubmissions = $uploadedProdiSubmissions->where('periode_tahun', $activeTsFilter);
    }
    $uploadedProdiSubmissions = $uploadedProdiSubmissions->sortByDesc('periode_tahun');
@endphp

<div class="min-h-screen flex flex-col lg:flex-row bg-[#f4f6fb] text-slate-800">
    {{-- Sidebar Kaprodi --}}
    <aside class="w-full lg:w-72 bg-[#0f172a] text-white flex flex-col justify-between p-4 shrink-0">
        <div class="space-y-4">
            <div class="flex items-center gap-3 px-1 pt-1">
                <div class="h-10 w-10 rounded-xl bg-indigo-600 flex items-center justify-center font-bold text-xs text-white shrink-0">
                    LK
                </div>
                <div class="min-w-0">
                    <p class="font-bold text-sm leading-tight truncate">Sistem Pendalaman Infokom</p>
                    <p class="text-[11px] text-indigo-300 font-medium truncate">LKPS LAM-INFOKOM</p>
                    <p class="text-[11px] text-slate-400 truncate">Portal Ketua Program Studi</p>
                </div>
            </div>

            <p class="px-2 pt-2 text-[10px] font-bold tracking-wider text-slate-400 uppercase">Menu Utama Kaprodi</p>

            <div class="space-y-1">
                <a href="{{ route('kaprodi.dashboard', ['menu' => 'ringkasan']) }}"
                   class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-xs font-semibold transition {{ $isRingkasan ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/70' }}">
                    <span>Ringkasan Dashboard</span>
                </a>

                <a href="{{ route('lkps.kaprodi') }}"
                   class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-xs font-semibold transition {{ $isKelolaData ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/70' }}">
                    <span>Kelola Data Prodi (1.A - 2.B)</span>
                </a>

                <div class="space-y-1">
                    <a href="{{ route('kaprodi.dashboard', ['menu' => 'rekap_dosen', 'dosen_modul' => 'SEMUA']) }}"
                       class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-xs font-semibold transition {{ $isRekapDosen ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/70' }}">
                        <span>Rekap &amp; Periksa Dosen</span>
                        <span class="rounded-md bg-slate-800/90 px-2 py-0.5 text-[11px] text-slate-200">{{ \App\Models\LkpsEntry::where('pemilik', 'dosen')->where('prodi', auth()->user()->prodi)->count() }}</span>
                    </a>

                    @if($isRekapDosen)
                        <div class="ml-2 pl-2.5 border-l border-slate-700/80 space-y-1 py-1">
                            @foreach($dosenSubMenus as $code => $label)
                                @php
                                    $isSubActive = ($activeDosenModul === $code);
                                    $subCount = \App\Models\LkpsEntry::where('pemilik', 'dosen')->where('prodi', auth()->user()->prodi)->where('kode_tabel', $code)->count();
                                @endphp
                                <a href="{{ route('kaprodi.dashboard', ['menu' => 'rekap_dosen', 'dosen_modul' => $code]) }}"
                                   class="flex items-center justify-between gap-2 rounded-lg px-2.5 py-2 text-[11px] transition {{ $isSubActive ? 'bg-indigo-500/30 text-indigo-200 font-bold border border-indigo-400/40' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                                    <span class="truncate">{{ $label }}</span>
                                    <span class="rounded bg-slate-800 px-1.5 py-0.5 text-[10px] font-semibold shrink-0 {{ $isSubActive ? 'text-indigo-200' : 'text-slate-300' }}">
                                        {{ $code }}@if($subCount > 0) ({{ $subCount }})@endif
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <a href="{{ route('lkps.tabel', ['sub' => 'prodi']) }}"
                   class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-xs font-semibold transition text-slate-300 hover:bg-slate-800/70">
                    <span>Menu Tabel</span>
                </a>

                <div class="ml-2 pl-2.5 border-l border-slate-700/80 space-y-1 py-1">
                    <a href="{{ route('lkps.tabel', ['sub' => 'prodi']) }}"
                       class="block rounded-lg px-2.5 py-2 text-[11px] text-slate-300 hover:bg-slate-800/80 hover:text-white">Tabel Prodi</a>
                    <a href="{{ route('lkps.tabel', ['sub' => 'dosen']) }}"
                       class="block rounded-lg px-2.5 py-2 text-[11px] text-slate-300 hover:bg-slate-800/80 hover:text-white">Tabel Dosen</a>
                </div>

                <a href="{{ route('kaprodi.dashboard', ['menu' => 'kelola_akun']) }}"
                   class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-xs font-semibold transition {{ $isKelolaAkun ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/70' }}">
                    <span>Kelola Akun Staf</span>
                    <span class="rounded-md bg-slate-800 px-2 py-0.5 text-[11px] text-slate-200">{{ $stafUserCollection->count() }}</span>
                </a>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="mt-6 pt-3 border-t border-slate-800">
            @csrf
            <button type="submit" class="w-full rounded-xl bg-slate-800/90 border border-slate-700 py-2.5 text-xs font-semibold text-slate-200 hover:bg-rose-600 hover:border-rose-600 hover:text-white transition">
                Keluar / Logout
            </button>
        </form>
    </aside>

    {{-- Konten Utama --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200/80 px-6 py-3 flex items-center justify-between gap-4">
            <p class="text-xs text-slate-500 truncate">
                Sistem Pendalaman Infokom • LKPS LAM-INFOKOM
            </p>

            <div class="flex items-center gap-3 shrink-0">
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-bold text-slate-900 leading-tight">{{ $user->name ?? 'Kaprodisif' }}</p>
                    <p class="text-[10px] text-slate-500">NIDN/ID: {{ $user->identifier ?? '07383' }} • {{ $user->prodi ?? 'SIF' }}</p>
                </div>
                <div class="h-9 w-9 rounded-xl bg-indigo-600 flex items-center justify-center font-bold text-xs text-white shadow-sm">
                    {{ $initials }}
                </div>
            </div>
        </header>

        <main class="flex-1 p-5 md:p-7 space-y-5">
            @if (session('success_popup'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-xs text-emerald-800 font-semibold">
                    {{ session('success_popup') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl bg-rose-50 border border-rose-200 p-4 text-xs text-rose-800 font-semibold">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- HEADER ATAS KELOLA / RINGKASAN --}}
            @if(!$isKelolaAkun)
                <div class="rounded-2xl bg-white p-6 border border-slate-200/90 shadow-2xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                        <div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 text-indigo-700 px-3 py-1 text-xs font-semibold">
                                <span class="h-1.5 w-1.5 rounded-full bg-indigo-600"></span>
                                Ketua Program Studi — {{ $user->prodi ?? 'Teknik Informatika' }}
                            </span>
                            <h1 class="text-2xl font-bold text-slate-900 mt-2.5">
                                @if($isRingkasan) Dashboard Ringkasan Kaprodi
                                @elseif($isRekapDosen) Rekap &amp; Periksa Dosen: <span class="text-indigo-600">{{ $activeDosenModul === 'SEMUA' ? 'Semua Modul' : ($dosenSubMenus[$activeDosenModul] ?? $activeDosenModul) }}</span>
                                @elseif($isKelolaData) Data Prodi
                                @endif
                            </h1>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 shrink-0">
                        <form method="GET" action="{{ route('kaprodi.dashboard') }}" id="tsFilterForm" class="flex flex-wrap items-center gap-2 bg-slate-50 p-2 rounded-xl border border-slate-200">
                            @foreach(request()->except(['ts_filter', 'ts_year', 'menu']) as $key => $val)
                                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                            @endforeach
                            <input type="hidden" name="menu" value="{{ $activeMenuKey }}">

                            <div class="flex items-center gap-1">
                                <label for="ts_year" class="text-xs font-bold text-slate-700">TS =</label>
                                <select name="ts_year" id="ts_year" onchange="this.form.submit()" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-indigo-500">
                                    @for($y = $tahunBerjalan + 1; $y >= $tahunBerjalan - 5; $y--)
                                        <option value="{{ $y }}" @selected($selectedTsYear === $y)>
                                            {{ $y }} @if($y === $tahunBerjalan)(Terbaru)@endif
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <span class="text-slate-300">|</span>

                            <div class="flex items-center gap-1">
                                <label for="ts_filter" class="text-xs font-bold text-slate-700">Filter:</label>
                                <select name="ts_filter" id="ts_filter" onchange="this.form.submit()" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-bold text-indigo-700 focus:ring-2 focus:ring-indigo-500">
                                    <option value="">-- Semua --</option>
                                    <option value="TS" {{ $activeTsFilter === 'TS' ? 'selected' : '' }}>TS ({{ $selectedTsYear }})</option>
                                    <option value="TS-1" {{ $activeTsFilter === 'TS-1' ? 'selected' : '' }}>TS-1 ({{ $selectedTsYear - 1 }})</option>
                                    <option value="TS-2" {{ $activeTsFilter === 'TS-2' ? 'selected' : '' }}>TS-2 ({{ $selectedTsYear - 2 }})</option>
                                    <option value="TS-3" {{ $activeTsFilter === 'TS-3' ? 'selected' : '' }}>TS-3 ({{ $selectedTsYear - 3 }})</option>
                                </select>
                            </div>
                        </form>

                        <a href="{{ route('lkps.kaprodi') }}" class="rounded-xl bg-indigo-600 px-5 py-3 text-xs font-bold text-white shadow-md hover:bg-indigo-700 transition flex items-center gap-2">
                            <span class="text-sm">+</span> Input Data Mandiri Prodi
                        </a>
                    </div>
                </div>
            @else
                <div class="rounded-2xl bg-white p-6 border border-slate-200/90 shadow-2xs">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 text-indigo-700 px-3 py-1 text-xs font-semibold">
                        <span class="h-1.5 w-1.5 rounded-full bg-indigo-600"></span>
                        Ketua Program Studi — {{ $user->prodi ?? 'Teknik Informatika' }}
                    </span>
                    <h1 class="text-2xl font-bold text-slate-900 mt-2.5">Manajemen Akun Staf Pemantau</h1>
                </div>
            @endif

            {{-- 1. KONDISI: RINGKASAN DASHBOARD UTAMA --}}
            @if($isRingkasan)
                <div class="space-y-5">
                    {{-- 4 KARTU STATISTIK UTAMA --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                        <div class="rounded-2xl bg-emerald-50/60 p-6 border-2 border-emerald-300 shadow-sm transition">
                            <span class="text-emerald-900 text-sm font-bold">Input Mandiri</span>
                            <p class="text-3xl font-extrabold text-slate-900 mt-4">{{ ($stats['total_2a'] ?? 0) + ($stats['total_2b'] ?? 0) }} Data</p>
                            <p class="text-xs text-slate-600 mt-1.5 font-medium">Tabel 2.A.1 - 2.B.6</p>
                        </div>
                        <div class="rounded-2xl bg-sky-50/60 p-6 border-2 border-sky-300 shadow-sm transition">
                            <span class="text-sky-900 text-sm font-bold">Data Dosen Terekap</span>
                            <p class="text-3xl font-extrabold text-slate-900 mt-4">{{ $stats['total_dosen_rekap'] ?? 0 }} Data</p>
                            <p class="text-xs text-slate-600 mt-1.5 font-medium">DTPR LAM-INFOKOM</p>
                        </div>
                        <div class="rounded-2xl bg-pink-50/60 p-6 border-2 border-pink-300 shadow-sm transition">
                            <span class="text-pink-900 text-sm font-bold">Mahasiswa &amp; Staf</span>
                            <p class="text-3xl font-extrabold text-slate-900 mt-4">{{ $mhsCollection->count() }} Mhs</p>
                            <p class="text-xs text-slate-600 mt-1.5 font-medium">SDM &amp; Staf Pemantau</p>
                        </div>
                        <div class="rounded-2xl bg-amber-50/60 p-6 border-2 border-amber-300 shadow-sm transition">
                            <span class="text-amber-900 text-sm font-bold">Dana Hibah</span>
                            <p class="text-3xl font-extrabold text-slate-900 mt-4">{{ $formattedDana }}</p>
                            <p class="text-xs text-slate-600 mt-1.5 font-medium">Penelitian &amp; PkM</p>
                        </div>
                    </div>

                    {{-- DIAGRAM & VISUALISASI CAPAIAN TARGET --}}
                    <div class="rounded-2xl bg-white p-6 border border-slate-200/90 shadow-2xs space-y-5">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Monitoring &amp; Diagram Capaian Target Akreditasi</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Visualisasi progress kelengkapan dokumen dan target verifikasi data LKPS.</p>
                            </div>
                            <span class="rounded-full bg-indigo-50 text-indigo-700 px-3 py-1 text-xs font-bold">
                                TS = {{ $selectedTsYear }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Progress Bar 1: Data Mandiri Prodi --}}
                            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                                <div class="flex justify-between text-xs font-bold">
                                    <span class="text-slate-700">Target Kelengkapan Data Prodi (2.A - 2.B)</span>
                                    <span class="{{ ($stats['persen_mandiri'] ?? 0) < 100 ? 'text-amber-600' : 'text-emerald-600' }}">
                                        {{ $stats['capaian_mandiri'] ?? 0 }} / {{ $stats['target_mandiri'] ?? 9 }} Tabel ({{ $stats['persen_mandiri'] ?? 0 }}%)
                                    </span>
                                </div>
                                <div class="w-full bg-slate-200 rounded-full h-3 overflow-hidden">
                                    <div class="h-3 rounded-full transition-all duration-500 {{ ($stats['persen_mandiri'] ?? 0) < 100 ? 'bg-amber-500' : 'bg-emerald-500' }}" style="width: {{ $stats['persen_mandiri'] ?? 0 }}%"></div>
                                </div>
                                <p class="text-[11px] text-slate-500">
                                    @if(($stats['persen_mandiri'] ?? 0) < 100)
                                        Target belum tercapai sepenuhnya. Harap lengkapi sisa tabel mandiri prodi.
                                    @else
                                        Target data mandiri prodi telah tercapai 100%.
                                    @endif
                                </p>
                            </div>

                            {{-- Progress Bar 2: Rekap Dosen & Tridarma --}}
                            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                                <div class="flex justify-between text-xs font-bold">
                                    <span class="text-slate-700">Target Dokumen DTPR (Tridarma)</span>
                                    <span class="{{ ($stats['persen_dosen'] ?? 0) < 100 ? 'text-amber-600' : 'text-emerald-600' }}">
                                        {{ $stats['capaian_dosen'] ?? 0 }} / {{ $stats['target_dosen'] ?? 40 }} Berkas ({{ $stats['persen_dosen'] ?? 0 }}%)
                                    </span>
                                </div>
                                <div class="w-full bg-slate-200 rounded-full h-3 overflow-hidden">
                                    <div class="h-3 rounded-full transition-all duration-500 {{ ($stats['persen_dosen'] ?? 0) < 100 ? 'bg-indigo-500' : 'bg-emerald-500' }}" style="width: {{ $stats['persen_dosen'] ?? 0 }}%"></div>
                                </div>
                                <p class="text-[11px] text-slate-500">
                                    @if(($stats['persen_dosen'] ?? 0) < 100)
                                        Masih ada dokumen dosen yang perlu divalidasi atau di-upload.
                                    @else
                                        Seluruh target verifikasi dokumen dosen telah terpenuhi.
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- PANEL PUSAT PENGAWASAN & PENGELOLAAN --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="rounded-2xl bg-white p-6 border border-slate-200/90 shadow-2xs space-y-4">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Pengelolaan Data Prodi</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Kelola dan input tabel internal program studi (2.A.1 s.d 2.B.6) sesuai standar borang.</p>
                            </div>
                            <div class="pt-2">
                                <a href="{{ route('lkps.kaprodi') }}" class="inline-flex items-center justify-center w-full rounded-xl bg-indigo-50 border border-indigo-200 py-2.5 text-xs font-bold text-indigo-700 hover:bg-indigo-100 transition">
                                    Buka Menu Data Prodi →
                                </a>
                            </div>
                        </div>

                        <div class="rounded-2xl bg-white p-6 border border-slate-200/90 shadow-2xs space-y-4">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Rekap &amp; Pemeriksaan Dosen</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Validasi, periksa, serta koreksi data pengajuan dosen pada 8 sub-modul Tridarma secara terpusat.</p>
                            </div>
                            <div class="pt-2">
                                <a href="{{ route('kaprodi.dashboard', ['menu' => 'rekap_dosen', 'dosen_modul' => 'SEMUA']) }}" class="inline-flex items-center justify-center w-full rounded-xl bg-indigo-50 border border-indigo-200 py-2.5 text-xs font-bold text-indigo-700 hover:bg-indigo-100 transition">
                                    Buka Rekap Dosen →
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- TABEL DAFTAR DATA YANG TELAH DI-UPLOAD DI URUTKAN SESUAI TS BESERTA STATUS --}}
                    <div class="rounded-2xl bg-white p-6 border border-slate-200/90 shadow-2xs space-y-4">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Daftar Keseluruhan Data Upload Prodi</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Diurutkan secara otomatis berdasarkan periode TS beserta status validasinya.</p>
                            </div>
                            <span class="rounded-full bg-indigo-50 text-indigo-700 px-3 py-1 text-xs font-bold">
                                Total: {{ count($uploadedProdiSubmissions ?? []) }} Data
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead class="bg-slate-50 uppercase text-[10px] text-slate-500 border-b border-slate-200">
                                    <tr>
                                        <th class="py-3 px-4">Periode TS</th>
                                        <th class="py-3 px-4">Tahun</th>
                                        <th class="py-3 px-4">Sub-Tabel / Modul</th>
                                        <th class="py-3 px-4">Keterangan Atribut</th>
                                        <th class="py-3 px-4 text-center">Jumlah / Nominal</th>
                                        <th class="py-3 px-4 text-center">Status</th>
                                        <th class="py-3 px-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($uploadedProdiSubmissions ?? [] as $sub)
                                        @php
                                            $status = $sub->status_verifikasi ?? ($sub->status ?? 'Pending');
                                            $statusClass = match(strtolower($status)) {
                                                'approved', 'selesai' => 'bg-emerald-100 text-emerald-800',
                                                'revisi', 'perbaikan' => 'bg-rose-100 text-rose-800',
                                                default => 'bg-amber-100 text-amber-800',
                                            };

                                            $calcYear = $selectedTsYear;
                                            if (($sub->periode_tahun ?? '') === 'TS-1') $calcYear = $selectedTsYear - 1;
                                            elseif (($sub->periode_tahun ?? '') === 'TS-2') $calcYear = $selectedTsYear - 2;
                                            elseif (($sub->periode_tahun ?? '') === 'TS-3') $calcYear = $selectedTsYear - 3;
                                        @endphp
                                        <tr class="hover:bg-slate-50/50">
                                            <td class="py-3 px-4 font-bold text-indigo-600">
                                                <span class="px-2 py-0.5 rounded bg-indigo-50 border border-indigo-100">
                                                    {{ $sub->periode_tahun ?? 'TS' }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 font-semibold text-slate-800">
                                                {{ $calcYear }}
                                            </td>
                                            <td class="py-3 px-4 font-bold text-slate-800">{{ $sub->sub_tabel ?? '2.A.1' }}</td>
                                            <td class="py-3 px-4 text-slate-900">{{ $sub->detail['keterangan'] ?? ($sub->keterangan ?? '-') }}</td>
                                            <td class="py-3 px-4 text-center text-slate-600">{{ $sub->detail['jumlah'] ?? '-' }}</td>
                                            <td class="py-3 px-4 text-center">
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $statusClass }}">
                                                    {{ ucfirst($status) }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 text-right">
                                                <a href="{{ route('kaprodi.dashboard', ['menu' => 'kelola_data', 'sub_tabel' => $sub->sub_tabel ?? '2.A.1']) }}" class="text-indigo-600 font-bold hover:underline">Kelola</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="py-10 text-center text-slate-400">
                                                Belum ada data dokumen atau pengajuan prodi yang di-upload pada periode ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            {{-- 2. KONDISI: REKAP & PERIKSA DOSEN --}}
            @elseif($isRekapDosen)
                @php
                    $skemaModul = $activeDosenModul !== 'SEMUA' ? \App\Models\LkpsEntry::skema($activeDosenModul) : null;
                @endphp
                @if($skemaModul && ($skemaModul['pemilik'] ?? '') === 'dosen')
                    {{-- Submenu modul dipilih: kaprodi menginput data dosen dengan form Instrumen LKPS --}}
                    <div class="rounded-2xl bg-white p-6 border border-slate-200/90 shadow-2xs space-y-4">
                        <div class="border-b border-slate-100 pb-3">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Instrumen LKPS · Tabel {{ $activeDosenModul }}</p>
                            <h2 class="text-base font-bold text-slate-900 mt-0.5">Form Input {{ $skemaModul['nama'] }} ({{ $activeDosenModul }})</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Isi atribut sesuai tabel LKPS. Data tersimpan berstatus Pending sampai diperiksa.</p>
                        </div>
                        @include('lkps.partials.form-fields', [
                            'skema' => $skemaModul,
                            'aksi' => route('lkps.dosen.store', $activeDosenModul),
                            'metode' => null,
                            'isi' => [],
                            'tombol' => 'Simpan Data ' . $activeDosenModul,
                        ])
                    </div>

                    <div class="rounded-2xl bg-white p-6 border border-slate-200/90 shadow-2xs">
                        <h2 class="text-base font-bold text-slate-900">Riwayat {{ $skemaModul['nama'] }} ({{ $activeDosenModul }})</h2>
                        @include('lkps.partials.daftar', [
                            'skema' => $skemaModul,
                            'entri' => \App\Models\LkpsEntry::with('user')
                                ->where('pemilik', 'dosen')
                                ->where('kode_tabel', $activeDosenModul)
                                ->where('prodi', auth()->user()->prodi)
                                ->latest()
                                ->get(),
                        ])
                    </div>
                @else
                <div class="rounded-2xl bg-white p-6 border border-slate-200/90 shadow-2xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Daftar Pengajuan Dosen — Modul: <span class="text-indigo-600">{{ $activeDosenModul }}</span></h2>
                            <p class="text-xs text-slate-500 mt-0.5">Menampilkan data terekap sesuai filter periode aktif.</p>
                        </div>
                        <span class="rounded-full bg-indigo-50 text-indigo-700 px-3 py-1 text-xs font-bold">
                            Total: {{ count($filteredDosenSubmissions ?? []) }} Data
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead class="bg-slate-50 uppercase text-[10px] text-slate-500 border-b border-slate-200">
                                <tr>
                                    <th class="py-3 px-4">Modul / Kode</th>
                                    <th class="py-3 px-4">Nama Modul</th>
                                    <th class="py-3 px-4">Periode TS</th>
                                    <th class="py-3 px-4">Total SKS / Dana</th>
                                    <th class="py-3 px-4 text-center">Status Verifikasi</th>
                                    <th class="py-3 px-4 text-right">Aksi Pemeriksaan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($filteredDosenSubmissions ?? [] as $sub)
                                    @php
                                        $status = $sub->status_verifikasi ?? 'Pending';
                                        $statusClass = match(strtolower($status)) {
                                            'approved' => 'bg-emerald-100 text-emerald-800',
                                            'revisi' => 'bg-rose-100 text-rose-800',
                                            default => 'bg-amber-100 text-amber-800',
                                        };
                                    @endphp
                                    <tr class="hover:bg-slate-50/50">
                                        <td class="py-3 px-4 font-bold text-indigo-600">{{ $sub->kode_tabel }}</td>
                                        <td class="py-3 px-4 text-slate-900 font-medium">{{ $sub->nama_modul ?? '-' }}</td>
                                        <td class="py-3 px-4 text-slate-600 font-semibold">{{ $sub->tahun_periode ?? '-' }}</td>
                                        <td class="py-3 px-4 text-slate-600">
                                            @if($sub->total_sks > 0) {{ $sub->total_sks }} SKS @endif
                                            @if($sub->besaran_pendanaan > 0) Rp {{ number_format($sub->besaran_pendanaan, 0, ',', '.') }} @endif
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $statusClass }}">
                                                {{ $status }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-right">
                                            <button type="button" onclick="alert('Pemeriksaan ID: {{ $sub->id }}')" class="rounded-lg border border-indigo-300 bg-indigo-50 px-3 py-1.5 font-semibold text-indigo-700 hover:bg-indigo-100 transition">
                                                Periksa Data
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-10 text-center text-slate-400">
                                            Belum ada data pengajuan dosen untuk modul <strong>{{ $activeDosenModul }}</strong> pada periode ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif

            {{-- 3. KONDISI: KELOLA DATA PRODI (DATA PRODI) --}}
            @elseif($isKelolaData)
                @php
                    $subTablesMap = $kaprodiSubTables ?? [
                        '2.A.1' => ['label' => '2.A.1 Data Mahasiswa (Penerimaan, Reguler, RPL, Afirmasi & Kebutuhan Khusus)'],
                        '2.A.2' => ['label' => '2.A.2 Keragaman Asal Mahasiswa (2024/2025, 2025/2026, 2026/2027)'],
                        '2.A.3' => ['label' => '2.A.3 Kondisi Jumlah Mahasiswa (Baru, Aktif, Lulus, DO)'],
                        '2.B.1' => ['label' => '2.B.1 Tabel Isi Pembelajaran (CPL, CPMK & Mata Kuliah per Semester)'],
                        '2.B.2' => ['label' => '2.B.2 Pemetaan CPL dan Profil Lulusan (PL)'],
                        '2.B.3' => ['label' => '2.B.3 Peta Pemenuhan CPL'],
                        '2.B.4' => ['label' => '2.B.4 Rata-rata Masa Tunggu Lulusan (Bulan)'],
                        '2.B.5' => ['label' => '2.B.5 Kesesuaian Bidang Kerja Lulusan (Infokom / Non-Infokom / Wirausaha)'],
                        '2.B.6' => ['label' => '2.B.6 Kepuasan Pengguna Lulusan & Rencana Tindak Lanjut'],
                    ];
                    if (!array_key_exists($selectedSubTable, $subTablesMap)) {
                        $selectedSubTable = '2.A.1';
                    }

                    $currentSubTableUploads = $uploadedProdiSubmissions->filter(function($item) use ($selectedSubTable) {
                        return isset($item->sub_tabel) && $item->sub_tabel === $selectedSubTable;
                    });
                @endphp

                <div class="space-y-6">
                    <div class="rounded-2xl bg-white p-5 md:p-6 border border-slate-200/90 shadow-2xs space-y-5">
                        <div class="flex flex-wrap gap-1.5 pb-3 border-b border-slate-100">
                            @foreach($subTablesMap as $subKey => $subInfo)
                                <a href="{{ route('kaprodi.dashboard', ['menu' => 'kelola_data', 'sub_tabel' => $subKey, 'ts_year' => $selectedTsYear, 'ts_filter' => $activeTsFilter]) }}"
                                   class="inline-flex items-center gap-1.5 rounded-xl px-3 py-2 text-xs font-semibold transition {{ $selectedSubTable === $subKey ? 'bg-indigo-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                                    <span>{{ $subKey }}</span>
                                </a>
                            @endforeach
                        </div>

                        <div>
                            <h2 class="text-base font-bold text-slate-900">{{ $subTablesMap[$selectedSubTable]['label'] }}</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Formulir input mandiri sesuai standar atribut borang LKPS.</p>
                        </div>

                        <form action="{{ route('kaprodi.pengajuan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                            @csrf
                            <input type="hidden" name="sub_tabel" value="{{ $selectedSubTable }}">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-semibold text-slate-700 mb-1">Periode TS *</label>
                                    <select name="periode_tahun" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 bg-white font-medium text-slate-800">
                                        <option value="TS">TS ({{ $selectedTsYear }})</option>
                                        <option value="TS-1">TS-1 ({{ $selectedTsYear - 1 }})</option>
                                        <option value="TS-2">TS-2 ({{ $selectedTsYear - 2 }})</option>
                                        <option value="TS-3">TS-3 ({{ $selectedTsYear - 3 }})</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-semibold text-slate-700 mb-1">Unggah Berkas Bukti (PDF/Excel) *</label>
                                    <input type="file" name="berkas_bukti" required class="w-full rounded-xl border border-slate-300 px-3 py-2 bg-white file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700">
                                </div>
                            </div>

                            <div class="pt-2 border-t border-slate-100">
                                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                                    <p class="font-bold text-indigo-700 mb-2">Atribut Input Mandiri: {{ $selectedSubTable }}</p>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                        <div>
                                            <label class="block font-semibold text-slate-700 mb-1">Keterangan / Nilai Data *</label>
                                            <input type="text" name="detail[keterangan]" required placeholder="Masukkan data sesuai kolom tabel..." class="w-full rounded-xl border border-slate-300 px-3 py-2 bg-white">
                                        </div>
                                        <div>
                                            <label class="block font-semibold text-slate-700 mb-1">Jumlah / Nominal *</label>
                                            <input type="number" step="any" name="detail[jumlah]" required placeholder="0" class="w-full rounded-xl border border-slate-300 px-3 py-2 bg-white">
                                        </div>
                                        <div>
                                            <label class="block font-semibold text-slate-700 mb-1">Catatan Tambahan</label>
                                            <input type="text" name="catatan" placeholder="Opsional..." class="w-full rounded-xl border border-slate-300 px-3 py-2 bg-white">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-end pt-3">
                                <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2.5 font-semibold text-white hover:bg-indigo-700 transition shadow-sm">
                                    Simpan Data {{ $selectedSubTable }}
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="rounded-2xl bg-white p-5 md:p-6 border border-slate-200/90 shadow-2xs space-y-4">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Daftar Data Upload — {{ $subTablesMap[$selectedSubTable]['label'] }}</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Diurutkan secara otomatis berdasarkan periode TS aktif.</p>
                            </div>
                            <span class="rounded-full bg-indigo-50 text-indigo-700 px-3 py-1 text-xs font-bold">
                                Total: {{ count($currentSubTableUploads) }} Data
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead class="bg-slate-50 uppercase text-[10px] text-slate-500 border-b border-slate-200">
                                    <tr>
                                        <th class="py-3 px-4">Periode TS</th>
                                        <th class="py-3 px-4">Tahun</th>
                                        <th class="py-3 px-4">Keterangan / Atribut</th>
                                        <th class="py-3 px-4">Jumlah / Nominal</th>
                                        <th class="py-3 px-4 text-center">Status</th>
                                        <th class="py-3 px-4">Berkas Bukti</th>
                                        <th class="py-3 px-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($currentSubTableUploads as $upload)
                                        @php
                                            $status = $upload->status_verifikasi ?? ($upload->status ?? 'Pending');
                                            $statusClass = match(strtolower($status)) {
                                                'approved', 'selesai' => 'bg-emerald-100 text-emerald-800',
                                                'revisi', 'perbaikan' => 'bg-rose-100 text-rose-800',
                                                default => 'bg-amber-100 text-amber-800',
                                            };

                                            $calcYearUpload = $selectedTsYear;
                                            if (($upload->periode_tahun ?? '') === 'TS-1') $calcYearUpload = $selectedTsYear - 1;
                                            elseif (($upload->periode_tahun ?? '') === 'TS-2') $calcYearUpload = $selectedTsYear - 2;
                                            elseif (($upload->periode_tahun ?? '') === 'TS-3') $calcYearUpload = $selectedTsYear - 3;
                                        @endphp
                                        <tr class="hover:bg-slate-50/50">
                                            <td class="py-3 px-4 font-bold text-indigo-600">
                                                <span class="px-2 py-0.5 rounded bg-indigo-50 border border-indigo-100">
                                                    {{ $upload->periode_tahun ?? 'TS' }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 font-semibold text-slate-800">
                                                {{ $calcYearUpload }}
                                            </td>
                                            <td class="py-3 px-4 text-slate-900 font-medium">
                                                {{ $upload->detail['keterangan'] ?? ($upload->keterangan ?? '-') }}
                                            </td>
                                            <td class="py-3 px-4 text-slate-600">
                                                {{ $upload->detail['jumlah'] ?? '-' }}
                                            </td>
                                            <td class="py-3 px-4 text-center">
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $statusClass }}">
                                                    {{ ucfirst($status) }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4">
                                                @if(!empty($upload->berkas_bukti))
                                                    <a href="{{ asset('storage/' . $upload->berkas_bukti) }}" target="_blank" class="text-indigo-600 font-semibold hover:underline">
                                                        📄 Lihat Berkas
                                                    </a>
                                                @else
                                                    <span class="text-slate-400">Tidak ada</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-4 text-right">
                                                <button type="button" onclick="alert('Kelola data ID: {{ $upload->id ?? 1 }}')" class="rounded-lg border border-slate-300 px-3 py-1 font-semibold text-slate-700 hover:bg-slate-100 transition">
                                                    Kelola
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="py-8 text-center text-slate-400">
                                                Belum ada data yang di-upload untuk tabel <strong>{{ $selectedSubTable }}</strong> pada periode TS ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            {{-- 4. KONDISI: KELOLA AKUN STAF --}}
            @elseif($isKelolaAkun)
                <div class="rounded-2xl bg-white p-6 border border-slate-200/90 shadow-2xs space-y-6">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Pendaftaran &amp; Manajemen Akun Staf Pemantau</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Buat akun bagi staf biasa untuk membantu pemantauan dokumen dan ekspor berkas LKPS (tanpa hak verifikasi).</p>
                    </div>

                    <form action="{{ route('kaprodi.staf.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-200 text-xs">
                        @csrf
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap Staf *</label>
                            <input type="text" name="name" required placeholder="Nama staf..." class="w-full rounded-xl border border-slate-300 px-3 py-2 bg-white">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Email / Username *</label>
                            <input type="email" name="email" required placeholder="staf@univ.ac.id" class="w-full rounded-xl border border-slate-300 px-3 py-2 bg-white">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Password *</label>
                            <input type="password" name="password" required placeholder="••••••••" class="w-full rounded-xl border border-slate-300 px-3 py-2 bg-white">
                        </div>
                        <div class="md:col-span-3 flex justify-end">
                            <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 font-semibold text-white hover:bg-indigo-700 transition">
                                + Buat Akun Staf Baru
                            </button>
                        </div>
                    </form>

                    <div>
                        <h3 class="text-sm font-bold text-slate-900 mb-3">Daftar Akun Staf</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead class="bg-slate-50 uppercase text-[10px] text-slate-500 border-b border-slate-200">
                                    <tr>
                                        <th class="py-3 px-4">Nama Staf</th>
                                        <th class="py-3 px-4">Email / Akun</th>
                                        <th class="py-3 px-4">Hak Akses Sistem</th>
                                        <th class="py-3 px-4 text-center">Status</th>
                                        <th class="py-3 px-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($stafUserCollection as $staf)
                                        <tr class="hover:bg-slate-50/50">
                                            <td class="py-3 px-4 font-bold text-slate-900">{{ $staf->name }}</td>
                                            <td class="py-3 px-4 text-slate-600">{{ $staf->email }}</td>
                                            <td class="py-3 px-4">
                                                <span class="rounded-md bg-amber-50 text-amber-800 border border-amber-200 px-2 py-0.5 font-semibold text-[10px]">
                                                    Pantau &amp; Ekspor Dokumen (Tanpa Hak Verifikasi)
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 text-center">
                                                <span class="text-emerald-600 font-bold">Aktif</span>
                                            </td>
                                            <td class="py-3 px-4 text-right">
                                                <span class="text-slate-400 text-xs">Edit</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="py-8 text-center text-slate-400">Belum ada akun staf yang dibuat.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </main>
    </div>
</div>
@endsection