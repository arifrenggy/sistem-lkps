{{-- Daftar data yang sudah diinput, status Pending/Revisi/Disetujui --}}
<div class="mt-6">
    <div class="flex items-center justify-between mb-3">
        <h3 class="text-sm font-bold text-slate-700">Daftar Data Tersimpan</h3>
        <span class="text-xs text-slate-500">{{ $entri->count() }} entri</span>
    </div>

    @if($entri->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-8 text-center text-sm text-slate-500">
            Belum ada data pada tabel ini. Isi form di atas untuk menambah.
        </div>
    @else
        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Judul / Data</th>
                        <th class="px-4 py-3 text-left">Ringkasan</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($entri as $e)
                        @php [$badge, $label] = $e->badgeStatus(); @endphp
                        <tr class="align-top">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-800">{{ $e->judulTampil() }}</p>
                                <p class="text-xs text-slate-500">
                                    {{ $e->kode_tabel }} · {{ $e->user?->name ?? '-' }} · {{ $e->created_at->format('d/m/Y H:i') }}
                                </p>
                                @if($e->catatan_kaprodi)
                                    <p class="mt-1 text-xs text-amber-700">Catatan kaprodi: {{ $e->catatan_kaprodi }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600">
                                @foreach(($e->data ?? []) as $k => $v)
                                    @if(!is_null($v) && $v !== '')
                                        <span class="inline-block mr-2 mb-1 rounded-md bg-slate-100 px-2 py-0.5">
                                            {{ $skema['kolom'][collect($skema['kolom'])->search(fn($c) => $c['key'] === $k)]['label'] ?? $k }}: {{ $v }}
                                        </span>
                                    @endif
                                @endforeach
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-block rounded-full border px-2.5 py-1 text-xs font-bold {{ $badge }}">{{ $label }}</span>
                                @if($e->berkas_bukti)
                                    <a href="{{ asset('storage/'.$e->berkas_bukti) }}" target="_blank"
                                       class="mt-1 block text-xs font-semibold text-emerald-700 underline">Lihat berkas</a>
                                @endif
                                @if($e->link_bukti)
                                    <a href="{{ $e->link_bukti }}" target="_blank"
                                       class="mt-1 block text-xs font-semibold text-sky-700 underline">Link bukti</a>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <button type="button" onclick="openModal('modal-edit-{{ $e->id }}')"
                                        class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    {{ $e->status === 'Revisi' ? 'Revisi' : 'Ubah' }}
                                </button>
                                <form method="POST" action="{{ route('lkps.destroy', $e) }}" class="inline"
                                      onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Modal ubah/revisi --}}
        @foreach($entri as $e)
            <div id="modal-edit-{{ $e->id }}" class="hidden fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-slate-900/50 p-4">
                <div class="mt-10 w-full max-w-3xl rounded-2xl bg-white p-6 shadow-2xl">
                    <div class="mb-4 flex items-center justify-between">
                        <h4 class="text-sm font-bold text-slate-800">Ubah Data {{ $e->kode_tabel }}</h4>
                        <button type="button" onclick="closeModal('modal-edit-{{ $e->id }}')"
                                class="text-slate-400 hover:text-slate-600">✕</button>
                    </div>
                    @include('lkps.partials.form-fields', [
                        'skema' => $skema,
                        'aksi' => route('lkps.update', $e),
                        'metode' => 'PUT',
                        'isi' => $e->data ?? [],
                        'link' => $e->link_bukti,
                        'catatan' => $e->catatan,
                        'tombol' => 'Simpan Perubahan',
                    ])
                </div>
            </div>
        @endforeach
    @endif
</div>
