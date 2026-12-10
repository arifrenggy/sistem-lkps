<?php

namespace App\Http\Controllers;

use App\Models\LkpsEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LkpsController extends Controller
{
    /**
     * Kunci yang dipakai sebagai judul entri, berurutan sesuai prioritas.
     */
    private const KUNCI_JUDUL = ['judul_penelitian', 'judul_publikasi', 'judul_pkm', 'judul'];

    // ==================== KAPRODI: Kelola Data Prodi ====================

    public function kelolaProdi(Request $request)
    {
        $kode = $request->query('tabel', '1.A.1');
        $skema = LkpsEntry::skema($kode);

        abort_unless($skema && $skema['pemilik'] === 'prodi', 404);

        $prodi = $request->user()->prodi;

        return view('lkps.kelola-prodi', [
            'kodeAktif' => $kode,
            'skemaAktif' => $skema,
            'daftarTabel' => $this->skemaPemilik('prodi'),
            'entri' => LkpsEntry::where('pemilik', 'prodi')
                ->where('kode_tabel', $kode)
                ->where('prodi', $prodi)
                ->latest()
                ->get(),
        ]);
    }

    public function storeProdi(Request $request, string $kode)
    {
        return $this->simpan($request, $kode, 'prodi');
    }

    // ==================== DOSEN: Instrumen LKPS ====================

    public function instrumenDosen(Request $request)
    {
        $kode = $request->query('tabel', '1.A.4');
        $skema = LkpsEntry::skema($kode);

        abort_unless($skema && $skema['pemilik'] === 'dosen', 404);

        return view('lkps.instrumen-dosen', [
            'kodeAktif' => $kode,
            'skemaAktif' => $skema,
            'daftarTabel' => $this->skemaPemilik('dosen'),
            'entri' => LkpsEntry::where('pemilik', 'dosen')
                ->where('kode_tabel', $kode)
                ->when($request->user()->role === 'kaprodi',
                    fn ($q) => $q->where('prodi', $request->user()->prodi),
                    fn ($q) => $q->where('user_id', $request->user()->id))
                ->latest()
                ->get(),
        ]);
    }

    public function storeDosen(Request $request, string $kode)
    {
        return $this->simpan($request, $kode, 'dosen');
    }

    // ==================== MENU TABEL (rekap) ====================

    public function tabel(Request $request)
    {
        $user = $request->user();
        $sub = $request->query('sub', 'prodi');

        abort_unless(in_array($sub, ['prodi', 'dosen'], true), 404);

        $kodeList = LkpsEntry::kodeUntuk($sub);

        // Dibuka dari menu modul: tampilkan satu tabel saja.
        $kode = $request->query('kode');
        if ($kode && in_array($kode, $kodeList, true)) {
            $kodeList = [$kode];
        }

        $entri = LkpsEntry::where('pemilik', $sub)
            ->when($sub === 'prodi' && $user->role === 'kaprodi', fn ($q) => $q->where('prodi', $user->prodi))
            ->when($sub === 'dosen' && $user->role === 'dosen', fn ($q) => $q->where('user_id', $user->id))
            ->when($sub === 'dosen' && $user->role === 'kaprodi', fn ($q) => $q->where('prodi', $user->prodi))
            ->orderBy('kode_tabel')
            ->latest()
            ->get()
            ->groupBy('kode_tabel');

        return view('lkps.tabel', [
            'sub' => $sub,
            'kodeList' => $kodeList,
            'perKode' => $entri,
            'skema' => LkpsEntry::skema(),
        ]);
    }

    // ==================== SIMPAN / UBAH / HAPUS ====================

    /**
     * Berkas yang ditolak PHP karena melebihi post_max_size tidak muncul sebagai file,
     * sehingga pengguna perlu diberi tahu penyebabnya.
     */
    private function pastikanUnggahanMasuk(Request $request): void
    {
        if ($request->hasFile('berkas_bukti')) {
            return;
        }

        $panjang = (int) $request->server('CONTENT_LENGTH');
        if ($panjang > 0 && empty($request->all()) && empty($request->files->all())) {
            throw ValidationException::withMessages([
                'berkas_bukti' => 'Berkas gagal diunggah karena ukurannya melebihi batas server. Perkecil berkas atau naikkan upload_max_filesize dan post_max_size pada php.ini.',
            ]);
        }
    }

    private function simpan(Request $request, string $kode, string $pemilik)
    {
        $skema = LkpsEntry::skema($kode);
        abort_unless($skema && $skema['pemilik'] === $pemilik, 404);

        $this->pastikanUnggahanMasuk($request);

        $data = $request->validate($this->aturanValidasi($skema));
        $user = $request->user();

        $entri = new LkpsEntry();
        $entri->user_id = $user->id;
        $entri->prodi = $user->prodi;
        $entri->kode_tabel = $kode;
        $entri->ts = $this->tahunAkademik();
        $entri->pemilik = $pemilik;
        $entri->data = $this->rapikanData($skema, $data);
        $entri->judul = $this->ambilJudul($entri->data);
        $entri->link_bukti = $data['link_bukti'] ?? null;
        $entri->catatan = $data['catatan'] ?? null;
        $entri->status = 'Pending';
        $entri->berkas_bukti = $this->simpanBerkas($request);
        $entri->save();

        return redirect()
            ->back()
            ->with('success_popup', "Data tabel {$kode} berhasil disimpan dan berstatus Pending.");
    }

    public function update(Request $request, LkpsEntry $entry)
    {
        $this->pastikanBoleh($request, $entry);

        $skema = LkpsEntry::skema($entry->kode_tabel);
        $data = $request->validate($this->aturanValidasi($skema));

        $entry->data = $this->rapikanData($skema, $data);
        $entry->judul = $this->ambilJudul($entry->data);
        $entry->link_bukti = $data['link_bukti'] ?? $entry->link_bukti;
        $entry->catatan = $data['catatan'] ?? $entry->catatan;

        if ($berkas = $this->simpanBerkas($request)) {
            $entry->berkas_bukti = $berkas;
        }

        // Setelah direvisi, entri kembali menunggu pemeriksaan.
        $entry->status = 'Pending';
        $entry->catatan_kaprodi = null;
        $entry->save();

        return redirect()->back()->with('success_popup', "Data tabel {$entry->kode_tabel} berhasil diperbarui.");
    }

    public function destroy(Request $request, LkpsEntry $entry)
    {
        $this->pastikanBoleh($request, $entry);

        if ($entry->berkas_bukti) {
            Storage::disk('public')->delete($entry->berkas_bukti);
        }

        $kode = $entry->kode_tabel;
        $entry->delete();

        return redirect()->back()->with('success_popup', "Data tabel {$kode} dihapus.");
    }

    /**
     * Kaprodi menetapkan status entri dosen: Disetujui atau Revisi.
     */
    public function verifikasi(Request $request)
    {
        abort_unless(in_array($request->user()->role, ['kaprodi', 'staf', 'superadmin'], true), 403);

        $data = $request->validate([
            'entri_id' => ['required', 'integer', 'exists:lkps_entries,id'],
            'status' => ['required', Rule::in(['Disetujui', 'Revisi', 'Pending'])],
            'catatan_kaprodi' => ['nullable', 'string', 'max:500'],
        ]);

        $entry = LkpsEntry::findOrFail($data['entri_id']);

        // Kaprodi hanya boleh memverifikasi entri prodinya sendiri.
        if ($request->user()->role === 'kaprodi') {
            abort_unless($entry->prodi === $request->user()->prodi, 403, 'Entri ini milik prodi lain.');
        }

        $entry->update([
            'status' => $data['status'],
            'catatan_kaprodi' => $data['catatan_kaprodi'] ?? null,
        ]);

        return redirect()->back()->with('success_popup', "Status entri {$entry->kode_tabel} ditetapkan: {$data['status']}.");
    }

    // ==================== BANTUAN ====================

    private function skemaPemilik(string $pemilik): array
    {
        return collect(LkpsEntry::skema())
            ->filter(fn ($t) => ($t['pemilik'] ?? '') === $pemilik)
            ->all();
    }

    private function aturanValidasi(array $skema): array
    {
        $aturan = [];

        foreach ($skema['kolom'] as $kolom) {
            $key = $kolom['key'];
            $aturan[$key] = match ($kolom['type']) {
                'number' => ['nullable', 'numeric'],
                'select' => ['nullable', Rule::in($kolom['options'] ?? [])],
                'textarea' => ['nullable', 'string', 'max:2000'],
                default => ['nullable', 'string', 'max:255'],
            };
        }

        $aturan['link_bukti'] = ['nullable', 'string', 'max:500'];
        $aturan['catatan'] = ['nullable', 'string', 'max:500'];
        $aturan['berkas_bukti'] = ['nullable', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx'];

        return $aturan;
    }

    private function rapikanData(array $skema, array $data): array
    {
        $hasil = [];

        foreach ($skema['kolom'] as $kolom) {
            $nilai = $data[$kolom['key']] ?? null;
            $hasil[$kolom['key']] = $kolom['type'] === 'number' && $nilai !== null && $nilai !== ''
                ? (float) $nilai
                : $nilai;
        }

        return $hasil;
    }

    private function ambilJudul(array $data): ?string
    {
        foreach (self::KUNCI_JUDUL as $kunci) {
            if (! empty($data[$kunci])) {
                return Str::limit((string) $data[$kunci], 250);
            }
        }

        return null;
    }

    private function simpanBerkas(Request $request): ?string
    {
        if (! $request->hasFile('berkas_bukti')) {
            return null;
        }

        return $request->file('berkas_bukti')->store('bukti-lkps', 'public');
    }

    private function pastikanBoleh(Request $request, LkpsEntry $entry): void
    {
        $user = $request->user();

        $boleh = $entry->user_id === $user->id
            || ($user->role === 'kaprodi' && $entry->prodi === $user->prodi)
            || $user->is_super_admin;

        abort_unless($boleh, 403);
    }

    /**
     * Tahun akademik berjalan (pergantian tiap September).
     */
    private function tahunAkademik(): string
    {
        $awal = now()->month >= 9 ? now()->year : now()->year - 1;

        return $awal . '/' . ($awal + 1);
    }
}
