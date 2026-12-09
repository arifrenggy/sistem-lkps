@extends('layouts.app')

@section('title', ($activeModuleName ? $activeModuleName . ' - ' : '') . 'Sistem Informasi Akreditasi LAM-INFOKOM')

@section('content')
@php
    $initials = collect(explode(' ', trim($user->name ?? 'DT')))
        ->filter()
        ->take(2)
        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');
    $initials = $initials ?: 'DT';
@endphp

<div class="min-h-screen flex flex-col lg:flex-row bg-[#f4f6fb] text-slate-800">
    {{-- Sidebar Gelap --}}
    <aside class="w-full lg:w-72 bg-[#0f172a] text-white flex flex-col justify-between p-4 shrink-0">
        <div class="space-y-4">
            {{-- Brand --}}
            <div class="flex items-center gap-3 px-1 pt-1">
                <div class="h-10 w-10 rounded-xl bg-indigo-600 flex items-center justify-center font-bold text-xs text-white shrink-0">
                    LK
                </div>
                <div class="min-w-0">
                    <p class="font-bold text-sm leading-tight truncate">Sistem Informasi Akreditasi</p>
                    <p class="text-[11px] text-indigo-300 font-medium truncate">LAM-INFOKOM</p>
                    <p class="text-[11px] text-slate-400 truncate">Portal Dosen / DTPR</p>
                </div>
            </div>

            <p class="px-2 pt-4 text-[10px] font-bold tracking-wider text-slate-400 uppercase">Navigasi &amp; 8 Modul Tridarma LKPS</p>

            {{-- Instrumen LKPS per tabel --}}
            <a href="{{ route('lkps.dosen') }}"
               class="mb-2 flex items-center justify-between rounded-xl bg-emerald-600 px-3.5 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-emerald-700">
                <span>Instrumen LKPS (Tabel Dosen)</span>
            </a>
            <a href="{{ route('lkps.tabel', ['sub' => 'dosen']) }}"
               class="mb-2 flex items-center justify-between rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-300 hover:bg-slate-800/70">
                <span>Menu Tabel</span>
            </a>

            {{-- Menu Utama --}}
            <a href="{{ route('dosen.dashboard') }}"
               class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-xs font-semibold transition {{ !$activeCode ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/70' }}">
                <span>Dashboard Dosen</span>
            </a>

            {{-- 8 Modul LKPS --}}
            <div class="space-y-1">
                @foreach($modules as $kode => $namaModul)
                    <a href="{{ route('dosen.dashboard', ['modul' => $kode]) }}"
                       class="flex items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-xs font-medium transition {{ $activeCode === $kode ? 'bg-indigo-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800/70' }}">
                        <span class="truncate">{{ $namaModul }}</span>
                        <span class="rounded-md px-2 py-0.5 text-[11px] font-mono shrink-0 {{ $activeCode === $kode ? 'bg-indigo-500 text-white' : 'bg-slate-800 text-slate-400' }}">
                            {{ $kode }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="mt-6 pt-3 border-t border-slate-800">
            @csrf
            <button type="submit" class="w-full rounded-xl bg-slate-800/90 border border-slate-700 py-2.5 text-xs font-semibold text-slate-200 hover:bg-rose-600 hover:border-rose-600 hover:text-white transition">
                Keluar / Logout
            </button>
        </form>
    </aside>

    {{-- Top Bar + Area Konten --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200/80 px-6 py-3 flex items-center justify-between gap-4">
            <p class="text-xs text-slate-500 truncate">
                Sistem Informasi Akreditasi LAM-INFOKOM (Modul Dosen / DTPR)
            </p>

            {{-- Profil Dosen di Kanan Atas --}}
            <div class="flex items-center gap-3 shrink-0">
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-bold text-slate-900 leading-tight">{{ $user->name }}</p>
                    <p class="text-[10px] text-slate-500">NIDN: {{ $user->identifier ?? '-' }} • {{ $user->jabatan_fungsional ?? 'DTPR' }}</p>
                </div>
                <div class="h-9 w-9 rounded-xl bg-indigo-600 flex items-center justify-center font-bold text-xs text-white shadow-sm">
                    {{ $initials }}
                </div>
            </div>
        </header>

        <main class="flex-1 p-5 md:p-7 space-y-5">
            @if(!$activeCode)
                {{-- HALAMAN DASHBOARD DOSEN --}}
                <div class="rounded-2xl bg-white p-6 border border-slate-200/90 shadow-2xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                        <div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 text-indigo-700 px-3 py-1 text-xs font-semibold">
                                <span class="h-1.5 w-1.5 rounded-full bg-indigo-600"></span>
                                Dosen Tetap Program Studi (DTPR) — {{ $user->prodi ?? 'Teknik Informatika' }}
                            </span>
                            <h1 class="text-2xl font-bold text-slate-900 mt-2.5">Selamat Datang, {{ $user->name }}</h1>
                        </div>

                        {{-- DROPDOWN TOMBOL PILIH TS DI SAMPING KANAN SALAM --}}
                        <div class="relative inline-block text-left shrink-0">
                            <form method="GET" action="{{ route('dosen.dashboard') }}" id="tsFilterForm" class="flex items-center gap-2">
                                @if(request('status_filter'))
                                    <input type="hidden" name="status_filter" value="{{ request('status_filter') }}">
                                @endif
                                <label for="ts_filter" class="text-xs font-bold text-slate-600">Periode TS:</label>
                                <select name="ts_filter" id="ts_filter" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-bold text-indigo-700 focus:ring-2 focus:ring-indigo-500">
                                    <option value="">-- Semua Tahun (TS) --</option>
                                    <option value="TS" {{ request('ts_filter') === 'TS' ? 'selected' : '' }}>TS (Tahun Berjalan)</option>
                                    <option value="TS-1" {{ request('ts_filter') === 'TS-1' ? 'selected' : '' }}>TS-1 (1 Tahun Lalu)</option>
                                    <option value="TS-2" {{ request('ts_filter') === 'TS-2' ? 'selected' : '' }}>TS-2 (2 Tahun Lalu)</option>
                                    <option value="TS-3" {{ request('ts_filter') === 'TS-3' ? 'selected' : '' }}>TS-3 (3 Tahun Lalu)</option>
                                </select>
                            </form>
                        </div>
                    </div>
                    
                    {{-- Status Pengajuan (Bisa diklik untuk filter) --}}
                    <div class="rounded-xl bg-slate-50 border border-slate-200 px-4 py-2.5 text-xs font-semibold shrink-0">
                        <span class="text-slate-500 block mb-1">Status Pengajuan:</span>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('dosen.dashboard', array_merge(request()->all(), ['status_filter' => 'Approved'])) }}" class="text-emerald-700 hover:underline">
                                {{ $summary['approved'] }} Approved
                            </a>
                            <span class="text-slate-300">•</span>
                            <a href="{{ route('dosen.dashboard', array_merge(request()->all(), ['status_filter' => 'Pending'])) }}" class="text-amber-700 hover:underline">
                                {{ $summary['pending'] }} Pending
                            </a>
                            <span class="text-slate-300">•</span>
                            <a href="{{ route('dosen.dashboard', array_merge(request()->all(), ['status_filter' => 'Need Revision'])) }}" class="text-rose-700 hover:underline">
                                {{ $summary['revision'] }} Need Revision
                            </a>
                            @if(request('status_filter') || request('ts_filter'))
                                <span class="text-slate-300">•</span>
                                <a href="{{ route('dosen.dashboard') }}" class="text-indigo-600 hover:underline font-bold">Reset</a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- 4 Kartu Ringkasan Utama (Warna Pastel dengan Border Lebih Tegas) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                    <a href="{{ route('dosen.dashboard', ['modul' => '1.A.4']) }}" class="rounded-2xl bg-emerald-50/60 p-6 border-2 border-emerald-300 hover:border-emerald-500 shadow-sm transition">
                        <div class="flex items-center justify-between text-xs font-semibold">
                            <span class="text-emerald-900 text-sm font-bold">Beban EWMP</span>
                            <span class="rounded bg-emerald-200/80 text-emerald-900 px-2 py-0.5 font-mono text-xs font-bold">Tabel 1.A.4</span>
                        </div>
                        <p class="text-3xl font-extrabold text-slate-900 mt-4">{{ number_format($totalEwmpSks, 1) }} SKS</p>
                        <p class="text-xs text-slate-600 mt-1.5 font-medium">Total Beban Kerja (EWMP) Aktif</p>
                    </a>

                    <a href="{{ route('dosen.dashboard', ['modul' => '3.A.2']) }}" class="rounded-2xl bg-sky-50/60 p-6 border-2 border-sky-300 hover:border-sky-500 shadow-sm transition">
                        <div class="flex items-center justify-between text-xs font-semibold">
                            <span class="text-sky-900 text-sm font-bold">Riset &amp; Pengembangan</span>
                            <span class="rounded bg-sky-200/80 text-sky-900 px-2 py-0.5 font-mono text-xs font-bold">Tabel 3.A.2–3</span>
                        </div>
                        <p class="text-3xl font-extrabold text-slate-900 mt-4">{{ $risetCount }} Kegiatan</p>
                        <p class="text-xs text-slate-600 mt-1.5 font-medium">Penelitian &amp; Pengembangan DTPR</p>
                    </a>

                    <a href="{{ route('dosen.dashboard', ['modul' => '3.C.2']) }}" class="rounded-2xl bg-pink-50/60 p-6 border-2 border-pink-300 hover:border-pink-500 shadow-sm transition">
                        <div class="flex items-center justify-between text-xs font-semibold">
                            <span class="text-pink-900 text-sm font-bold">Publikasi &amp; HKI</span>
                            <span class="rounded bg-pink-200/80 text-pink-900 px-2 py-0.5 font-mono text-xs font-bold">Tabel 3.C &amp; 4.C</span>
                        </div>
                        <p class="text-3xl font-extrabold text-slate-900 mt-4">{{ $publikasiHkiCount }} Luaran</p>
                        <p class="text-xs text-slate-600 mt-1.5 font-medium">Publikasi Ilmiah &amp; Perolehan HKI</p>
                    </a>

                    <a href="{{ route('dosen.dashboard', ['modul' => '4.A.2']) }}" class="rounded-2xl bg-amber-50/60 p-6 border-2 border-amber-300 hover:border-amber-500 shadow-sm transition">
                        <div class="flex items-center justify-between text-xs font-semibold">
                            <span class="text-amber-900 text-sm font-bold">Pengabdian (PkM)</span>
                            <span class="rounded bg-amber-200/80 text-amber-900 px-2 py-0.5 font-mono text-xs font-bold">Tabel 4.A &amp; 4.C</span>
                        </div>
                        <p class="text-3xl font-extrabold text-slate-900 mt-4">{{ $pkmCount }} Kegiatan</p>
                        <p class="text-xs text-slate-600 mt-1.5 font-medium">PkM DTPR &amp; Diseminasi Hasil</p>
                    </a>
                </div>

                {{-- Akses Cepat 8 Modul LKPS Dosen --}}
                <div class="rounded-2xl bg-white p-6 border border-slate-200/90 shadow-2xs">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 mb-4">
                        <h2 class="text-base font-bold text-slate-900">Akses Cepat 8 Modul LKPS Dosen (DTPR)</h2>
                        <span class="text-xs text-slate-400">Klik kartu modul untuk mengelola data &amp; unggah bukti</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                        @foreach($modules as $kode => $namaModul)
                            <a href="{{ route('dosen.dashboard', ['modul' => $kode]) }}"
                               class="rounded-xl border border-slate-200/90 bg-white p-4 hover:border-indigo-400 hover:bg-indigo-50/20 transition">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-semibold text-indigo-600">Tabel {{ $kode }}</span>
                                    <span class="font-bold text-slate-800">{{ $countsByCode[$kode] ?? 0 }}</span>
                                </div>
                                <p class="font-bold text-sm text-slate-900 mt-2">{{ $namaModul }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Riwayat Pengajuan (Difilter Berdasarkan TS & Status) --}}
                <div class="rounded-2xl bg-white border border-slate-200/90 shadow-2xs overflow-hidden">
                    <div class="p-6 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">
                                Riwayat Pengajuan Berdasarkan Tahun 
                                @if(request('ts_filter')) (Periode: {{ request('ts_filter') }}) @endif
                                @if(request('status_filter')) (Status: {{ request('status_filter') }}) @endif
                            </h2>
                            <p class="text-xs text-slate-500 mt-0.5">Daftar rekapitulasi pengajuan terurut berdasarkan periode dan tahun pelaporan (TS)</p>
                        </div>
                        <a href="{{ route('dosen.dashboard', ['modul' => '1.A.4']) }}"
                           class="rounded-xl bg-indigo-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-indigo-700 shrink-0">
                            + Tambah Data Tridarma
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                                <tr>
                                    <th class="py-3.5 px-4">Modul &amp; Tabel LKPS</th>
                                    <th class="py-3.5 px-4">Uraian / Keterangan</th>
                                    <th class="py-3.5 px-4">Tahun / Periode (TS)</th>
                                    <th class="py-3.5 px-4">Berkas Bukti</th>
                                    <th class="py-3.5 px-4">Status Verifikasi</th>
                                    <th class="py-3.5 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @php
                                    $filteredSubmissions = $submissions;
                                    if(request('status_filter')) {
                                        $filteredSubmissions = $filteredSubmissions->where('status_verifikasi', request('status_filter'));
                                    }
                                    if(request('ts_filter')) {
                                        $filteredSubmissions = $filteredSubmissions->filter(function($item) {
                                            return str_contains(strtoupper($item->tahun_periode), strtoupper(request('ts_filter')));
                                        });
                                    }
                                    $sortedSubmissions = $filteredSubmissions->sortByDesc('tahun_periode');
                                @endphp
                                @forelse($sortedSubmissions as $sub)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="py-4 px-4">
                                            <span class="rounded-lg bg-indigo-50 text-indigo-700 px-2.5 py-1 text-xs font-semibold">
                                                Tabel {{ $sub->kode_tabel }} • {{ $sub->nama_modul }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-4">
                                            <p class="font-bold text-slate-900">{{ $sub->judul_kegiatan ?? 'Data Tabel ' . $sub->kode_tabel }}</p>
                                            <p class="text-xs text-slate-400 mt-0.5">DTPR: {{ $user->name }}</p>
                                        </td>
                                        <td class="py-4 px-4 text-xs font-bold text-indigo-900">{{ $sub->tahun_periode }}</td>
                                        <td class="py-4 px-4 text-xs text-indigo-600 font-medium">
                                            {{ $sub->berkas_bukti ?: ($sub->link_bukti ?: '-') }}
                                        </td>
                                        <td class="py-4 px-4">
                                            @if($sub->status_verifikasi === 'Approved')
                                                <span class="rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1 text-xs font-semibold">● Approved</span>
                                            @elseif($sub->status_verifikasi === 'Need Revision')
                                                <span class="rounded-full bg-rose-50 text-rose-700 border border-rose-200 px-3 py-1 text-xs font-semibold">● Need Revision</span>
                                            @else
                                                <span class="rounded-full bg-amber-50 text-amber-700 border border-amber-200 px-3 py-1 text-xs font-semibold">● Pending</span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4 text-right">
                                            <a href="{{ route('dosen.dashboard', ['modul' => $sub->kode_tabel]) }}"
                                               class="inline-block rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                                Kelola Modul
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-slate-500">Belum ada data pengajuan untuk filter periode ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            @else
                {{-- HALAMAN KHUSUS MODUL LKPS DOSEN --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold text-indigo-600">Instrumen LKPS • Tabel {{ $activeCode }}</p>
                        <h1 class="text-2xl font-bold text-slate-900 mt-0.5">Pengelolaan {{ $activeModuleName }}</h1>
                    </div>
                    <a href="{{ route('dosen.dashboard') }}" class="text-xs font-semibold text-slate-600 hover:text-indigo-600">
                        ← Kembali ke Dashboard Dosen
                    </a>
                </div>

                <div class="rounded-2xl bg-white p-6 border border-slate-200/90 shadow-2xs">
                    @if($activeCode === '1.A.4')
                        <h2 class="text-base font-bold text-slate-900 mb-4">Form Input EWMP Dosen (Tabel 1.A.4)</h2>
                        <form action="{{ route('dosen.pengajuan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-sm">
                            @csrf
                            <input type="hidden" name="kode_tabel" value="1.A.4">
                            <input type="hidden" name="judul_kegiatan" value="Beban EWMP Dosen">

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tahun / Semester Akademik (Pilih TS) *</label>
                                    <select name="tahun_periode" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs">
                                        <option value="TS (2025/2026)">TS (Tahun Berjalan)</option>
                                        <option value="TS-1 (2024/2025)">TS-1 (1 Tahun Lalu)</option>
                                        <option value="TS-2 (2023/2024)">TS-2 (2 Tahun Lalu)</option>
                                        <option value="TS-3 (2022/2023)">TS-3 (3 Tahun Lalu)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pengajaran PS Sendiri (SKS)</label>
                                    <input type="number" step="0.5" min="0" name="pengajaran_ps_sendiri" value="0" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pengajaran PS Lain (SKS)</label>
                                    <input type="number" step="0.5" min="0" name="pengajaran_ps_lain" value="0" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Unggah Berkas Bukti SK / BKD</label>
                                    <input type="file" name="berkas_bukti" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Link Bukti Pendukung</label>
                                    <input type="url" name="link_bukti" placeholder="https://..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs">
                                </div>
                            </div>

                            <div class="flex justify-end pt-2">
                                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-xs font-semibold text-white hover:bg-indigo-700 transition">
                                    Simpan &amp; Kirim EWMP
                                </button>
                            </div>
                        </form>

                    @elseif(in_array($activeCode, ['3.A.2', '3.A.3', '4.A.2'], true))
                        @php 
                            $labelModul = match($activeCode) {
                                '3.A.2' => 'Penelitian DTPR & Hibah',
                                '3.A.3' => 'Pengembangan DTPR',
                                '4.A.2' => 'Pengabdian (PkM) DTPR & Hibah',
                                default => 'Kegiatan DTPR'
                            };
                        @endphp
                        <h2 class="text-base font-bold text-slate-900 mb-4">Form Input — {{ $labelModul }} (Tabel {{ $activeCode }})</h2>
                        <form action="{{ route('dosen.pengajuan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-sm">
                            @csrf
                            <input type="hidden" name="kode_tabel" value="{{ $activeCode }}">
                            <input type="hidden" name="judul_kegiatan" value="{{ $labelModul }}">

                            <div class="grid grid-cols-1 md:grid-cols-1 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Periode Pelaporan (TS) *</label>
                                    <select name="tahun_periode" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs">
                                        <option value="TS">TS (Tahun Berjalan)</option>
                                        <option value="TS-1">TS-1 (1 Tahun Lalu)</option>
                                        <option value="TS-2">TS-2 (2 Tahun Lalu)</option>
                                        <option value="TS-3">TS-3 (3 Tahun Lalu)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Unggah Berkas Bukti (PDF / Dokumen)</label>
                                    <input type="file" name="berkas_bukti" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Link Dokumen Pendukung (Opsional)</label>
                                    <input type="url" name="link_bukti" placeholder="https://..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs">
                                </div>
                            </div>

                            <div class="flex justify-end pt-2">
                                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-xs font-semibold text-white hover:bg-indigo-700 transition">
                                    Simpan &amp; Kirim Data Tabel {{ $activeCode }}
                                </button>
                            </div>
                        </form>

                    @else
                        <h2 class="text-base font-bold text-slate-900 mb-4">Form Input Luaran — {{ $activeModuleName }} (Tabel {{ $activeCode }})</h2>
                        <form action="{{ route('dosen.pengajuan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-sm">
                            @csrf
                            <input type="hidden" name="kode_tabel" value="{{ $activeCode }}">
                            <input type="hidden" name="judul_kegiatan" value="Luaran {{ $activeModuleName }}">

                            <div class="grid grid-cols-1 md:grid-cols-1 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Periode Pelaporan (TS) *</label>
                                    <select name="tahun_periode" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs">
                                        <option value="TS">TS (Tahun Berjalan)</option>
                                        <option value="TS-1">TS-1 (1 Tahun Lalu)</option>
                                        <option value="TS-2">TS-2 (2 Tahun Lalu)</option>
                                        <option value="TS-3">TS-3 (3 Tahun Lalu)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Unggah Sertifikat / Bukti Luaran (PDF / Gambar)</label>
                                    <input type="file" name="berkas_bukti" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Link URL Publikasi / HKI (Opsional)</label>
                                    <input type="url" name="link_bukti" placeholder="https://..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs">
                                </div>
                            </div>

                            <div class="flex justify-end pt-2">
                                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-xs font-semibold text-white hover:bg-indigo-700 transition">
                                    Simpan &amp; Kirim Luaran Tabel {{ $activeCode }}
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            @endif
        </main>
    </div>
</div>
@endsection