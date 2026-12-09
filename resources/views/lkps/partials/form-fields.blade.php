{{-- Form input yang dibangun otomatis dari skema tabel LKPS --}}
<form method="POST"
      action="{{ $aksi }}"
      enctype="multipart/form-data"
      class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @csrf
    @if(!empty($metode))
        @method($metode)
    @endif

    @foreach($skema['kolom'] as $kolom)
        @php
            $key = $kolom['key'];
            $nilai = old($key, $isi[$key] ?? '');
            $wajib = str_starts_with($key, 'judul');
        @endphp
        <div class="{{ $kolom['type'] === 'textarea' ? 'md:col-span-2' : '' }}">
            <label class="block text-xs font-semibold text-slate-600 mb-1">
                {{ $kolom['label'] }}
                @if($wajib)
                    <span class="text-rose-500">*</span>
                @endif
            </label>

            @if($kolom['type'] === 'textarea')
                <textarea name="{{ $key }}" rows="2"
                          class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                          @if($wajib) required @endif>{{ $nilai }}</textarea>
            @elseif($kolom['type'] === 'select')
                <select name="{{ $key }}"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                        @if($wajib) required @endif>
                    <option value="">-- pilih --</option>
                    @foreach($kolom['options'] as $opsi)
                        <option value="{{ $opsi }}" @selected($nilai === $opsi)>{{ $opsi }}</option>
                    @endforeach
                </select>
            @else
                <input type="{{ $kolom['type'] === 'number' ? 'number' : 'text' }}"
                       name="{{ $key }}"
                       value="{{ $nilai }}"
                       step="{{ $kolom['type'] === 'number' ? 'any' : '' }}"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                       @if($wajib) required @endif>
            @endif
        </div>
    @endforeach

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Link Bukti (opsional)</label>
        <input type="text" name="link_bukti" value="{{ old('link_bukti', $link ?? '') }}"
               placeholder="https://..."
               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Unggah Berkas Bukti (opsional)</label>
        <input type="file" name="berkas_bukti"
               class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-xs bg-white">
    </div>

    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan (opsional)</label>
        <input type="text" name="catatan" value="{{ old('catatan', $catatan ?? '') }}"
               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
    </div>

    <div class="md:col-span-2 flex justify-end">
        <button type="submit"
                class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white shadow hover:bg-emerald-700">
            {{ $tombol ?? 'Simpan Data' }}
        </button>
    </div>
</form>
