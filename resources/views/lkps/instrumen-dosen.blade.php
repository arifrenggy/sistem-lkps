@extends('layouts.app')

@section('title', 'Instrumen LKPS Dosen - ' . $kodeAktif)

@section('content')
<div class="min-h-screen bg-slate-100">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">{{ auth()->user()->role === 'kaprodi' ? 'Portal Kaprodi' : 'Portal Dosen' }}</p>
                <h1 class="text-lg font-bold text-slate-800">Instrumen LKPS Dosen</h1>
                <p class="text-xs text-slate-500">Prodi {{ auth()->user()->prodi ?? '-' }} · TS {{ $tsAktif ?? '2026/2027' }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ auth()->user()->role === 'kaprodi' ? route('kaprodi.dashboard') : route('dosen.dashboard') }}"
                   class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Dasbor</a>
                <a href="{{ route('lkps.tabel', ['sub' => 'dosen']) }}"
                   class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Menu Tabel</a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-6">
        {{-- Daftar tabel 1.A.1 - 2.B.6 --}}
        <div class="mb-5 flex flex-wrap gap-2">
            @foreach($daftarTabel as $kode => $t)
                <a href="{{ route('lkps.dosen', ['tabel' => $kode]) }}"
                   class="rounded-xl border px-3 py-2 text-xs font-bold transition
                          {{ $kode === $kodeAktif ? 'border-emerald-500 bg-emerald-600 text-white shadow' : 'border-slate-300 bg-white text-slate-700 hover:border-emerald-300' }}">
                    {{ $kode }}
                </a>
            @endforeach
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-[1fr_320px]">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="mb-4">
                    <h2 class="text-base font-bold text-slate-800">{{ $kodeAktif }} {{ $skemaAktif['nama'] }}</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Isi atribut sesuai tabel LKPS. Data tersimpan berstatus Pending sampai diperiksa.
                    </p>
                </div>

                @if($errors->any())
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">
                        <ul class="list-disc pl-4">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @include('lkps.partials.form-fields', [
                    'skema' => $skemaAktif,
                    'aksi' => route('lkps.dosen.store', $kodeAktif),
                    'metode' => null,
                    'isi' => [],
                    'tombol' => 'Simpan Data ' . $kodeAktif,
                ])
            </section>

            <aside class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-bold text-slate-700">Kolom tabel {{ $kodeAktif }}</h3>
                <ol class="mt-3 space-y-2 text-xs text-slate-600">
                    @foreach($skemaAktif['kolom'] as $i => $kolom)
                        <li class="flex gap-2">
                            <span class="font-bold text-slate-400">{{ $i + 1 }}.</span>
                            <span>{{ $kolom['label'] }}</span>
                        </li>
                    @endforeach
                </ol>
                <p class="mt-4 rounded-xl bg-slate-50 p-3 text-[11px] leading-relaxed text-slate-500">
                    Total {{ count($skemaAktif['kolom']) }} atribut, ditambah link bukti, berkas bukti, dan catatan.
                </p>
            </aside>
        </div>

        @include('lkps.partials.daftar', ['entri' => $entri, 'skema' => $skemaAktif])
    </main>
</div>
@endsection
