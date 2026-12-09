@extends('layouts.app')

@section('title', 'Dashboard Staf (Tendik) - Sistem Pendalaman Infokom')

@section('content')
@php
    $initials = collect(explode(' ', trim($user->name ?? 'ST')))
        ->filter()
        ->take(2)
        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');
    $initials = $initials ?: 'ST';
    $prodiCollection = $prodiList ?? collect();
    $kaprodiCollection = $kaprodiList ?? collect();

    $tahunTerbaru = (string) max(2026, (int) date('Y'));
    $daftarTahun = array_map('strval', range((int) $tahunTerbaru, 2019));
@endphp

<div class="min-h-screen flex flex-col lg:flex-row bg-[#f4f6fb] text-slate-800">
    {{-- Sidebar --}}
    <aside class="w-full lg:w-72 bg-[#0f172a] text-white flex flex-col justify-between p-4 shrink-0">
        <div class="space-y-4">
            <div class="flex items-center gap-3 px-1 pt-1">
                <div class="h-10 w-10 rounded-xl bg-indigo-600 flex items-center justify-center font-bold text-xs text-white shrink-0">
                    LK
                </div>
                <div class="min-w-0">
                    <p class="font-bold text-sm leading-tight truncate">Sistem Pendalaman Infokom</p>
                    <p class="text-[11px] text-indigo-300 font-medium truncate">LKPS LAM-INFOKOM</p>
                    <p class="text-[11px] text-slate-400 truncate">Portal Staf / Tendik</p>
                </div>
            </div>

            <p class="px-2 pt-4 text-[10px] font-bold tracking-wider text-slate-400 uppercase">Menu Utama Staf</p>

            <nav class="space-y-1 text-xs font-semibold">
                {{-- Menu 1: Pantau & Ekspor --}}
                <a href="{{ route('staf.dashboard', ['tab' => 'verifikasi']) }}"
                   class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition {{ ($tab ?? 'verifikasi') === 'verifikasi' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/70' }}">
                    <span>Pantau &amp; Ekspor</span>
                    <span class="rounded-md bg-slate-800 px-2 py-0.5 text-[11px] text-slate-200">{{ $queueStats['pending'] ?? 0 }}</span>
                </a>

                {{-- Menu Tabel: rekap tabel prodi & dosen --}}
                <a href="{{ route('lkps.tabel', ['sub' => 'prodi']) }}"
                   class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-slate-300 transition hover:bg-slate-800/70">
                    <span>Menu Tabel</span>
                </a>

                @unless(auth()->user()->akses_terbatas)
                {{-- Menu 2: Kelola Akun dan Prodi --}}
                <a href="{{ route('staf.dashboard', ['tab' => 'kaprodi']) }}"
                   class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition {{ ($tab ?? '') === 'kaprodi' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/70' }}">
                    <span>Kelola Akun dan Prodi</span>
                    <span class="rounded-md bg-amber-500/20 text-amber-200 px-2 py-0.5 text-[11px]">Admin</span>
                </a>
                @endunless
            </nav>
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
        {{-- Header Atas dengan Profil di Kanan --}}
        <header class="bg-white border-b border-slate-200/80 px-6 py-3 flex items-center justify-between gap-4">
            <p class="text-xs text-slate-500 truncate">
                Sistem Pendalaman Infokom • LKPS LAM-INFOKOM
            </p>

            <div class="flex items-center gap-3 shrink-0">
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-bold text-slate-900 leading-tight">{{ $user->name }}</p>
                    <p class="text-[10px] text-slate-500">{{ $user->jabatan_fungsional ?? 'Staf Verifikator & Admin Prodi' }}</p>
                </div>
                <div class="h-9 w-9 rounded-xl bg-indigo-600 flex items-center justify-center font-bold text-xs text-white shadow-sm">
                    {{ $initials }}
                </div>
            </div>
        </header>

        <main class="flex-1 p-5 md:p-7 space-y-5">
            @if ($errors->any())
                <div class="rounded-xl bg-rose-50 border border-rose-200 p-4 text-xs text-rose-700">
                    <p class="font-bold mb-1">Periksa kembali isian Anda:</p>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success_popup'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-xs font-semibold text-emerald-800">
                    {{ session('success_popup') }}
                </div>
            @endif

            @if(($tab ?? '') === 'kaprodi')
                {{-- TAB: KELOLA AKUN DAN PRODI --}}
                <div class="space-y-6">
                    <div class="rounded-2xl bg-white p-5 md:p-6 border border-slate-200/90 shadow-2xs">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 px-3 py-1 text-xs font-semibold">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-600"></span>
                            Akses Kelola Staf
                        </span>
                        <h1 class="text-xl md:text-2xl font-bold text-slate-900 mt-2">Kelola Akun dan Prodi</h1>
                        <p class="text-xs md:text-sm text-slate-500 mt-1">Tambahkan program studi baru, buat akun Kaprodi, atau ubah data akun Kaprodi.</p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        {{-- Form Tambah Prodi --}}
                        <div class="rounded-2xl bg-white p-6 border border-slate-200/90 shadow-2xs">
                            <h3 class="text-sm font-bold text-slate-900 mb-4">Tambah Program Studi Baru</h3>
                            <form action="{{ route('staf.prodi.store') }}" method="POST" class="space-y-4 text-xs">
                                @csrf
                                <div>
                                    <label class="block font-semibold text-slate-700 mb-1">Kode Prodi (Opsional)</label>
                                    <input type="text" name="kode_prodi" placeholder="Contoh: IF" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
                                </div>
                                <div>
                                    <label class="block font-semibold text-slate-700 mb-1">Nama Program Studi *</label>
                                    <input type="text" name="nama_prodi" required placeholder="Contoh: Teknik Informatika" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
                                </div>
                                <div>
                                    <label class="block font-semibold text-slate-700 mb-1">Fakultas</label>
                                    <input type="text" name="fakultas" value="Fakultas Sains dan Teknologi" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
                                </div>
                                <div class="flex justify-end pt-2">
                                    <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2.5 font-semibold text-white hover:bg-indigo-700 transition">
                                        + Simpan Program Studi
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- Form Buat Akun Kaprodi --}}
                        <div class="rounded-2xl bg-white p-6 border border-slate-200/90 shadow-2xs">
                            <h3 class="text-sm font-bold text-slate-900 mb-4">Buat Akun Kaprodi Baru</h3>
                            <form action="{{ route('staf.kaprodi.store') }}" method="POST" class="space-y-4 text-xs">
                                @csrf
                                <div>
                                    <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap &amp; Gelar *</label>
                                    <input type="text" name="name" required placeholder="Dr. Nama Kaprodi, M.Kom." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block font-semibold text-slate-700 mb-1">Email Login *</label>
                                        <input type="email" name="email" required placeholder="kaprodi@kampus.ac.id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-slate-700 mb-1">Password *</label>
                                        <input type="password" name="password" required placeholder="Min. 6 karakter" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block font-semibold text-slate-700 mb-1">NIDN / Identifier</label>
                                        <input type="text" name="identifier" placeholder="NIDN..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-slate-700 mb-1">Pilih Program Studi *</label>
                                        <select name="prodi" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
                                            <option value="">-- Pilih Prodi --</option>
                                            @foreach($prodiCollection as $p)
                                                <option value="{{ $p->nama_prodi }}">{{ $p->nama_prodi }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="flex justify-end pt-2">
                                    <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2.5 font-semibold text-white hover:bg-indigo-700 transition">
                                        + Buat Akun Kaprodi
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Tabel Daftar Akun Kaprodi Aktif --}}
                    <div class="rounded-2xl bg-white border border-slate-200/90 shadow-2xs overflow-hidden">
                        <div class="p-6 border-b border-slate-200/80">
                            <h3 class="text-base font-bold text-slate-900">Daftar Akun Ketua Program Studi (Kaprodi)</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Daftar seluruh kaprodi yang aktif mengelola instrumen akreditasi prodi masing-masing.</p>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead class="bg-slate-50 uppercase tracking-wider text-slate-500 border-b border-slate-200">
                                    <tr>
                                        <th class="py-3 px-4">Nama Kaprodi &amp; NIDN</th>
                                        <th class="py-3 px-4">Email</th>
                                        <th class="py-3 px-4">Program Studi</th>
                                        <th class="py-3 px-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($kaprodiCollection as $kpr)
                                        <tr class="hover:bg-slate-50/70">
                                            <td class="py-3.5 px-4 font-bold text-slate-900">
                                                {{ $kpr->name }}
                                                <span class="block font-normal text-slate-400 text-[11px]">NIDN: {{ $kpr->identifier ?? '-' }}</span>
                                            </td>
                                            <td class="py-3.5 px-4 text-slate-600">{{ $kpr->email }}</td>
                                            <td class="py-3.5 px-4">
                                                <span class="rounded-lg bg-indigo-50 text-indigo-700 px-2.5 py-1 font-semibold">
                                                    {{ $kpr->prodi ?? '-' }}
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-4 text-right">
                                                <button type="button" 
                                                        onclick="openEditKaprodiModal({{ $kpr->id }}, @js($kpr->name), @js($kpr->email), @js($kpr->identifier), @js($kpr->prodi))" 
                                                        class="rounded-xl bg-amber-50 text-amber-700 border border-amber-200 px-3 py-1.5 font-semibold hover:bg-amber-100 transition shadow-sm">
                                                    Edit / Ganti
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="py-8 text-center text-slate-400">Belum ada akun Kaprodi terdaftar.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            @else
                {{-- TAB: PANTAU & EKSPOR --}}
                <div class="rounded-2xl bg-white p-5 md:p-6 border border-slate-200/90 shadow-2xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 text-indigo-700 px-3 py-1 text-xs font-semibold">
                            <span class="h-1.5 w-1.5 rounded-full bg-indigo-600"></span>
                            Validasi &amp; Pantau Bukti LKPS
                        </span>
                        <h1 class="text-xl md:text-2xl font-bold text-slate-900 mt-2">Pantau &amp; Ekspor</h1>
                        <p class="text-xs md:text-sm text-slate-500 mt-1">Cek preview bukti secara langsung dan lakukan ekspor dokumen.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ $filteredQueue->first()['bukti_url'] ?? '#' }}" target="_blank"
                           class="rounded-xl border border-slate-300 px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            Lihat Berkas
                        </a>
                        <form action="{{ route('staf.dashboard') }}" method="GET" class="flex flex-wrap items-center gap-2">
                            <input type="hidden" name="tab" value="verifikasi">
                            <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari nama, kegiatan, modul..." class="rounded-xl border border-slate-300 px-3.5 py-2 text-xs w-48 sm:w-56">
                            <label class="text-[11px] font-semibold text-slate-500">TS</label>
                            <select name="ts" onchange="this.form.submit()" class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
                                <option value="">Semua TS</option>
                                @foreach(($daftarTs ?? collect()) as $ts)
                                    <option value="{{ $ts }}" @selected(($tsFilter ?? '') === $ts)>{{ $ts }}</option>
                                @endforeach
                            </select>
                            <label class="text-[11px] font-semibold text-slate-500">Tipe</label>
                            <select name="format" onchange="this.form.submit()" class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
                                @foreach(['PDF' => 'PDF', 'Excel' => 'Excel', 'Word' => 'Word'] as $val => $label)
                                    <option value="{{ $val }}" @selected(($formatEkspor ?? 'PDF') === $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-700">Cari</button>
                        </form>
                    </div>
                </div>

                {{-- Tabel Antrean Dokumen dengan Aksi Ekspor --}}
                <div class="rounded-2xl bg-white border border-slate-200/90 shadow-2xs overflow-hidden">
                    <div class="p-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between text-xs font-semibold text-slate-700">
                        <span>Antrean Pengajuan Dokumen Masuk (Total: {{ $queueStats['total'] ?? 0 }})</span>
                        <div class="flex gap-2">
                            <span class="text-amber-600">Pending: {{ $queueStats['pending'] ?? 0 }}</span>
                            <span class="text-emerald-600">Valid: {{ $queueStats['valid'] ?? 0 }}</span>
                            <span class="text-rose-600">Revisi: {{ $queueStats['revisi'] ?? 0 }}</span>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead class="bg-slate-50 uppercase text-slate-500 border-b border-slate-200">
                                <tr>
                                    <th class="py-3 px-4">Pengaju (DTPR)</th>
                                    <th class="py-3 px-4">Kategori &amp; Modul</th>
                                    <th class="py-3 px-4">Judul Kegiatan</th>
                                    <th class="py-3 px-4">Berkas Bukti</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4 text-right">Aksi Ekspor</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($filteredQueue ?? [] as $row)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="py-3.5 px-4 font-semibold text-slate-900">{{ $row['pengaju'] }}</td>
                                        <td class="py-3.5 px-4 text-indigo-600 font-medium">{{ $row['kategori'] }}</td>
                                        <td class="py-3.5 px-4 font-medium text-slate-800">{{ $row['judul'] }}</td>
                                        <td class="py-3.5 px-4">
                                            @if($row['bukti_url'])
                                                <a href="{{ $row['bukti_url'] }}" target="_blank" class="text-indigo-600 font-semibold hover:underline">
                                                    {{ $row['berkas'] }} ↗
                                                </a>
                                            @else
                                                <span class="text-slate-400">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4">
                                            @if($row['status'] === 'Approved')
                                                <span class="rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-1 font-semibold">● Approved</span>
                                            @elseif($row['status'] === 'Need Revision')
                                                <span class="rounded-full bg-rose-50 text-rose-700 border border-rose-200 px-2.5 py-1 font-semibold">● Need Revision</span>
                                            @else
                                                <span class="rounded-full bg-amber-50 text-amber-700 border border-amber-200 px-2.5 py-1 font-semibold">● Pending</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-right">
                                            @if($row['bukti_url'])
                                                <a href="{{ $row['bukti_url'] }}" target="_blank" class="rounded-xl bg-indigo-600 px-3.5 py-1.5 font-semibold text-white hover:bg-indigo-700 transition shadow-sm inline-block">
                                                    ↓ Ekspor {{ $formatEkspor ?? 'PDF' }}
                                                </a>
                                            @else
                                                <span class="text-slate-400">Tidak ada file</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-slate-400">Belum ada dokumen untuk dipantau dan diekspor saat ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </main>
    </div>
</div>

{{-- MODAL EDIT KAPRODI --}}
<div id="editKaprodiModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 border border-slate-200 shadow-xl space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-base font-bold text-slate-900">Edit / Ganti Akun Kaprodi</h3>
            <button type="button" onclick="closeEditKaprodiModal()" class="text-slate-400 hover:text-slate-600 font-bold text-lg">✕</button>
        </div>
        <form id="formEditKaprodi" method="POST" class="space-y-3 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap &amp; Gelar *</label>
                <input type="text" id="edit_name" name="name" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Email Login *</label>
                    <input type="email" id="edit_email" name="email" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Password Baru (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tetap" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">NIDN / Identifier</label>
                    <input type="text" id="edit_identifier" name="identifier" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Pilih Program Studi *</label>
                    <select id="edit_prodi" name="prodi" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
                        <option value="">-- Pilih Prodi --</option>
                        @foreach($prodiCollection as $p)
                            <option value="{{ $p->nama_prodi }}">{{ $p->nama_prodi }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeEditKaprodiModal()" class="rounded-xl bg-slate-100 px-4 py-2 font-semibold text-slate-600 hover:bg-slate-200 transition">Batal</button>
                <button type="submit" class="rounded-xl bg-amber-600 px-4 py-2 font-semibold text-white hover:bg-amber-700 transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditKaprodiModal(id, name, email, identifier, prodi) {
    const modal = document.getElementById('editKaprodiModal');
    const form = document.getElementById('formEditKaprodi');
    
    form.action = `/staf/kaprodi/${id}`;
    
    document.getElementById('edit_name').value = name || '';
    document.getElementById('edit_email').value = email || '';
    document.getElementById('edit_identifier').value = identifier || '';
    document.getElementById('edit_prodi').value = prodi || '';
    
    modal.classList.remove('hidden');
}

function closeEditKaprodiModal() {
    document.getElementById('editKaprodiModal').classList.add('hidden');
}
</script>
@endsection