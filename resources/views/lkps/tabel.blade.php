@extends('layouts.app')

@section('title', 'Tabel LKPS - ' . ucfirst($sub))

@section('content')
<div class="min-h-screen bg-slate-100">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Rekap Instrumen</p>
                <h1 class="text-lg font-bold text-slate-800">Menu Tabel</h1>
                <p class="text-xs text-slate-500">
                    Kumpulan data yang sudah diinput, tersusun sesuai urutan tabel LKPS.
                </p>
            </div>
            <div class="flex items-center gap-2">
                @if(auth()->user()->role === 'kaprodi')
                    <a href="{{ route('kaprodi.dashboard') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Dasbor Kaprodi</a>
                @elseif(auth()->user()->role === 'dosen')
                    <a href="{{ route('dosen.dashboard') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Dasbor Dosen</a>
                @else
                    <a href="{{ route('staf.dashboard') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Dasbor Staf</a>
                @endif
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-6">
        {{-- Sub-menu: Tabel Prodi dan Tabel Dosen --}}
        <div class="mb-5 inline-flex rounded-xl border border-slate-300 bg-white p-1">
            <a href="{{ route('lkps.tabel', ['sub' => 'prodi']) }}"
               class="rounded-lg px-4 py-2 text-sm font-bold {{ $sub === 'prodi' ? 'bg-emerald-600 text-white shadow' : 'text-slate-600 hover:bg-slate-50' }}">
                Tabel Prodi
            </a>
            <a href="{{ route('lkps.tabel', ['sub' => 'dosen']) }}"
               class="rounded-lg px-4 py-2 text-sm font-bold {{ $sub === 'dosen' ? 'bg-emerald-600 text-white shadow' : 'text-slate-600 hover:bg-slate-50' }}">
                Tabel Dosen
            </a>
        </div>

        @if(empty($kodeList))
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-10 text-center text-sm text-slate-500">
                Belum ada tabel pada kelompok ini.
            </div>
        @endif

        <div class="space-y-6">
            @foreach($kodeList as $kode)
                @php
                    $t = $skema[$kode];
                    $baris = $perKode[$kode] ?? collect();
                @endphp
                <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-3">
                        <div>
                            <h2 class="text-sm font-bold text-slate-800">{{ $kode }} {{ $t['nama'] }}</h2>
                            <p class="text-xs text-slate-500">{{ $baris->count() }} data tersimpan</p>
                        </div>
                        @if(auth()->user()->role === 'kaprodi' && $t['pemilik'] === 'prodi')
                            <a href="{{ route('lkps.kaprodi', ['tabel' => $kode]) }}"
                               class="rounded-lg border border-emerald-300 px-3 py-1.5 text-xs font-bold text-emerald-700 hover:bg-emerald-50">Isi data</a>
                        @elseif(in_array(auth()->user()->role, ['dosen', 'kaprodi'], true) && $t['pemilik'] === 'dosen')
                            <a href="{{ route('lkps.dosen', ['tabel' => $kode]) }}"
                               class="rounded-lg border border-emerald-300 px-3 py-1.5 text-xs font-bold text-emerald-700 hover:bg-emerald-50">Isi data</a>
                        @endif
                    </div>

                    @if($baris->isEmpty())
                        <p class="px-5 py-6 text-sm text-slate-500">Belum ada data.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-xs">
                                <thead class="bg-slate-50 uppercase tracking-wide text-slate-500">
                                    <tr>
                                        <th class="px-3 py-2 text-left">No</th>
                                        @foreach($t['kolom'] as $kolom)
                                            <th class="px-3 py-2 text-left">{{ $kolom['label'] }}</th>
                                        @endforeach
                                        <th class="px-3 py-2 text-left">Bukti</th>
                                        <th class="px-3 py-2 text-left">Status</th>
                                        @if($sub === 'dosen' && in_array(auth()->user()->role, ['kaprodi','staf','superadmin'], true))
                                            <th class="px-3 py-2 text-left">Periksa</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($baris as $i => $e)
                                        @php [$badge, $label] = $e->badgeStatus(); @endphp
                                        <tr>
                                            <td class="px-3 py-2 text-slate-500">{{ $i + 1 }}</td>
                                            @foreach($t['kolom'] as $kolom)
                                                <td class="px-3 py-2 text-slate-700">{{ $e->data[$kolom['key']] ?? '-' }}</td>
                                            @endforeach
                                            <td class="px-3 py-2">
                                                @if($e->berkas_bukti)
                                                    <a href="{{ asset('storage/'.$e->berkas_bukti) }}" target="_blank" class="font-semibold text-emerald-700 underline">Berkas</a>
                                                @endif
                                                @if($e->link_bukti)
                                                    <a href="{{ $e->link_bukti }}" target="_blank" class="font-semibold text-sky-700 underline">Link</a>
                                                @endif
                                                @if(!$e->berkas_bukti && !$e->link_bukti)
                                                    <span class="text-slate-400">-</span>
                                                @endif
                                            </td>
                                            <td class="px-3 py-2">
                                                <span class="rounded-full border px-2 py-0.5 font-bold {{ $badge }}">{{ $label }}</span>
                                            </td>
                                            @if($sub === 'dosen' && in_array(auth()->user()->role, ['kaprodi','staf','superadmin'], true))
                                                <td class="px-3 py-2">
                                                    <form method="POST" action="{{ route('lkps.verifikasi') }}" class="flex items-center gap-1">
                                                        @csrf
                                                        <input type="hidden" name="entri_id" value="{{ $e->id }}">
                                                        <input type="text" name="catatan_kaprodi" placeholder="catatan"
                                                               class="w-28 rounded-lg border border-slate-300 px-2 py-1 text-[11px]">
                                                        <button name="status" value="Disetujui"
                                                                class="rounded-lg bg-emerald-600 px-2 py-1 text-[11px] font-bold text-white">Setujui</button>
                                                        <button name="status" value="Revisi"
                                                                class="rounded-lg bg-amber-500 px-2 py-1 text-[11px] font-bold text-white">Revisi</button>
                                                    </form>
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            @endforeach
        </div>
    </main>
</div>
@endsection
