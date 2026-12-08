<?php

namespace App\Http\Controllers;

use App\Models\LecturerSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DosenController extends Controller
{
    public const MODULES = [
        '1.A.4' => 'Beban Kerja / EWMP',
        '3.A.2' => 'Penelitian DTPR & Hibah',
        '3.A.3' => 'Pengembangan DTPR',
        '3.C.2' => 'Publikasi Penelitian',
        '3.C.3' => 'Perolehan HKI Penelitian',
        '4.A.2' => 'PkM DTPR & Hibah',
        '4.C.2' => 'Diseminasi Hasil PkM',
        '4.C.3' => 'Perolehan HKI PkM',
    ];

    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $activeCode = $request->query('modul');

        if ($activeCode && !array_key_exists($activeCode, self::MODULES)) {
            $activeCode = null;
        }

        $allSubmissions = LecturerSubmission::where('user_id', $user->id)->latest()->get();

        $countsByCode = [];
        foreach (array_keys(self::MODULES) as $code) {
            $countsByCode[$code] = $allSubmissions->where('kode_tabel', $code)->count();
        }

        $totalEwmpSks = (float) $allSubmissions
            ->where('kode_tabel', '1.A.4')
            ->sum(fn ($item) => (float) ($item->total_sks ?? 0));

        $risetCount = $allSubmissions->whereIn('kode_tabel', ['3.A.2', '3.A.3'])->count();
        $publikasiHkiCount = $allSubmissions->whereIn('kode_tabel', ['3.C.2', '3.C.3', '4.C.3'])->count();
        $pkmCount = $allSubmissions->whereIn('kode_tabel', ['4.A.2', '4.C.2'])->count();

        $summary = [
            'approved' => $allSubmissions->where('status_verifikasi', 'Approved')->count(),
            'pending' => $allSubmissions->where('status_verifikasi', 'Pending')->count(),
            'revision' => $allSubmissions->where('status_verifikasi', 'Need Revision')->count(),
        ];

        $moduleSubmissions = $activeCode
            ? $allSubmissions->where('kode_tabel', $activeCode)->values()
            : collect();

        return view('dosen.dashboard', [
            'user' => $user,
            'modules' => self::MODULES,
            'activeCode' => $activeCode,
            'activeModuleName' => $activeCode ? self::MODULES[$activeCode] : null,
            'submissions' => $allSubmissions,
            'moduleSubmissions' => $moduleSubmissions,
            'countsByCode' => $countsByCode,
            'totalEwmpSks' => $totalEwmpSks,
            'risetCount' => $risetCount,
            'publikasiHkiCount' => $publikasiHkiCount,
            'pkmCount' => $pkmCount,
            'summary' => $summary,
        ]);
    }

    public function store(Request $request)
    {
        $kode = $request->input('kode_tabel');

        if (!array_key_exists($kode, self::MODULES)) {
            return redirect()->back()->withErrors(['kode_tabel' => 'Modul LKPS tidak valid.']);
        }

        $request->validate([
            'berkas_bukti' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
        ], [
            'berkas_bukti.required' => 'Upload gagal: Anda wajib mengunggah berkas bukti terlebih dahulu.',
            'berkas_bukti.file' => 'Upload gagal: Berkas bukti harus berupa file yang valid.',
            'berkas_bukti.mimes' => 'Upload gagal: Format berkas bukti harus PDF, DOC, DOCX, JPG, JPEG, atau PNG.',
            'berkas_bukti.max' => 'Upload gagal: Ukuran berkas bukti maksimal 10 MB.',
        ]);

        if (!$request->hasFile('berkas_bukti') || !$request->file('berkas_bukti')->isValid()) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['berkas_bukti' => 'Upload gagal: Berkas bukti belum terunggah atau tidak valid.']);
        }

        $uploadedFile = $request->file('berkas_bukti');
        $original = $uploadedFile->getClientOriginalName();
        $storedName = time() . '_' . $original;
        $storedPath = $uploadedFile->storeAs('berkas_dosen', $storedName, 'public');

        if (!$storedPath) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['berkas_bukti' => 'Upload gagal: Berkas bukti gagal disimpan ke server.']);
        }

        $fileName = $storedPath;

        if ($kode === '1.A.4') {
            $validated = $request->validate([
                'semester' => ['required', 'string', 'max:100'],
                'pengajaran_ps_sendiri' => ['nullable', 'numeric', 'min:0'],
                'pengajaran_ps_lain' => ['nullable', 'numeric', 'min:0'],
                'pengajaran_pt_lain' => ['nullable', 'numeric', 'min:0'],
                'sks_penelitian' => ['nullable', 'numeric', 'min:0'],
                'sks_pkm' => ['nullable', 'numeric', 'min:0'],
                'manajemen_ps_sendiri' => ['nullable', 'numeric', 'min:0'],
                'manajemen_pt_lain' => ['nullable', 'numeric', 'min:0'],
                'link_bukti' => ['nullable', 'string', 'max:255'],
            ]);

            $detailEwmp = [
                'pengajaran_ps_sendiri' => (float) ($validated['pengajaran_ps_sendiri'] ?? 0),
                'pengajaran_ps_lain' => (float) ($validated['pengajaran_ps_lain'] ?? 0),
                'pengajaran_pt_lain' => (float) ($validated['pengajaran_pt_lain'] ?? 0),
                'sks_penelitian' => (float) ($validated['sks_penelitian'] ?? 0),
                'sks_pkm' => (float) ($validated['sks_pkm'] ?? 0),
                'manajemen_ps_sendiri' => (float) ($validated['manajemen_ps_sendiri'] ?? 0),
                'manajemen_pt_lain' => (float) ($validated['manajemen_pt_lain'] ?? 0),
            ];

            $totalSks = round(array_sum($detailEwmp), 2);
            $judul = 'Beban Kerja Dosen (EWMP) — ' . $validated['semester'] . ' (' . number_format($totalSks, 2) . ' SKS)';

            LecturerSubmission::create([
                'user_id' => Auth::id(),
                'kode_tabel' => '1.A.4',
                'nama_modul' => self::MODULES['1.A.4'],
                'judul_kegiatan' => $judul,
                'tahun_periode' => $validated['semester'],
                'total_sks' => $totalSks,
                'detail_ewmp' => $detailEwmp,
                'berkas_bukti' => $fileName,
                'link_bukti' => $validated['link_bukti'] ?? null,
                'status_verifikasi' => 'Pending',
            ]);

            return redirect()->route('dosen.dashboard', ['modul' => '1.A.4'])
                ->with('success_popup', 'Data EWMP Berhasil Disimpan! Total ' . number_format($totalSks, 2) . ' SKS terkirim dengan status Pending.');
        }

        if (in_array($kode, ['3.A.2', '4.A.2'], true)) {
            $validated = $request->validate([
                'judul_kegiatan' => ['required', 'string', 'max:255'],
                'tahun_periode' => ['required', 'string', 'max:100'],
                'jumlah_mahasiswa' => ['nullable', 'integer', 'min:0'],
                'jenis_hibah' => ['nullable', 'string', 'max:255'],
                'sumber_lingkup' => ['nullable', 'string', 'max:50'],
                'durasi_tahun' => ['nullable', 'integer', 'min:0'],
                'dana_ts2' => ['nullable', 'numeric', 'min:0'],
                'dana_ts1' => ['nullable', 'numeric', 'min:0'],
                'dana_ts' => ['nullable', 'numeric', 'min:0'],
                'link_roadmap' => ['nullable', 'string', 'max:255'],
                'link_bukti' => ['nullable', 'string', 'max:255'],
            ]);

            $danaTs2 = (float) ($validated['dana_ts2'] ?? 0);
            $danaTs1 = (float) ($validated['dana_ts1'] ?? 0);
            $danaTs = (float) ($validated['dana_ts'] ?? 0);

            LecturerSubmission::create([
                'user_id' => Auth::id(),
                'kode_tabel' => $kode,
                'nama_modul' => self::MODULES[$kode],
                'judul_kegiatan' => $validated['judul_kegiatan'],
                'tahun_periode' => $validated['tahun_periode'],
                'jumlah_mahasiswa' => (int) ($validated['jumlah_mahasiswa'] ?? 0),
                'jenis_hibah' => $validated['jenis_hibah'] ?? null,
                'sumber_lingkup' => $validated['sumber_lingkup'] ?? 'N',
                'durasi_tahun' => (int) ($validated['durasi_tahun'] ?? 1),
                'dana_ts2' => $danaTs2,
                'dana_ts1' => $danaTs1,
                'dana_ts' => $danaTs,
                'besaran_pendanaan' => $danaTs2 + $danaTs1 + $danaTs,
                'link_roadmap' => $validated['link_roadmap'] ?? null,
                'berkas_bukti' => $fileName,
                'link_bukti' => $validated['link_bukti'] ?? null,
                'status_verifikasi' => 'Pending',
            ]);

            return redirect()->route('dosen.dashboard', ['modul' => $kode])
                ->with('success_popup', 'Data Berhasil Dikirim! Pengajuan ' . self::MODULES[$kode] . ' tersimpan dengan status Pending.');
        }

        if ($kode === '3.A.3') {
            $validated = $request->validate([
                'jenis_pengembangan' => ['required', 'string', 'max:255'],
                'tahun_periode' => ['required', 'string', 'max:100'],
                'link_bukti' => ['nullable', 'string', 'max:255'],
            ]);

            LecturerSubmission::create([
                'user_id' => Auth::id(),
                'kode_tabel' => '3.A.3',
                'nama_modul' => self::MODULES['3.A.3'],
                'judul_kegiatan' => $validated['jenis_pengembangan'],
                'tahun_periode' => $validated['tahun_periode'],
                'berkas_bukti' => $fileName,
                'link_bukti' => $validated['link_bukti'] ?? null,
                'status_verifikasi' => 'Pending',
            ]);

            return redirect()->route('dosen.dashboard', ['modul' => '3.A.3'])
                ->with('success_popup', 'Data Pengembangan DTPR Berhasil Dikirim! Status: Pending.');
        }

        if ($kode === '3.C.2') {
            $validated = $request->validate([
                'judul_kegiatan' => ['required', 'string', 'max:255'],
                'jenis_publikasi' => ['required', 'string', 'max:100'],
                'tahun_periode' => ['required', 'string', 'max:100'],
                'link_bukti' => ['nullable', 'string', 'max:255'],
            ]);

            LecturerSubmission::create([
                'user_id' => Auth::id(),
                'kode_tabel' => '3.C.2',
                'nama_modul' => self::MODULES['3.C.2'],
                'judul_kegiatan' => $validated['judul_kegiatan'],
                'jenis_hibah' => $validated['jenis_publikasi'],
                'tahun_periode' => $validated['tahun_periode'],
                'berkas_bukti' => $fileName,
                'link_bukti' => $validated['link_bukti'] ?? null,
                'status_verifikasi' => 'Pending',
            ]);

            return redirect()->route('dosen.dashboard', ['modul' => '3.C.2'])
                ->with('success_popup', 'Publikasi Penelitian Berhasil Disimpan! Status: Pending.');
        }

        if (in_array($kode, ['3.C.3', '4.C.3'], true)) {
            $validated = $request->validate([
                'judul_kegiatan' => ['required', 'string', 'max:255'],
                'jenis_hki' => ['required', 'string', 'max:150'],
                'tahun_periode' => ['required', 'string', 'max:100'],
                'link_bukti' => ['nullable', 'string', 'max:255'],
            ]);

            LecturerSubmission::create([
                'user_id' => Auth::id(),
                'kode_tabel' => $kode,
                'nama_modul' => self::MODULES[$kode],
                'judul_kegiatan' => $validated['judul_kegiatan'],
                'jenis_hibah' => $validated['jenis_hki'],
                'tahun_periode' => $validated['tahun_periode'],
                'berkas_bukti' => $fileName,
                'link_bukti' => $validated['link_bukti'] ?? null,
                'status_verifikasi' => 'Pending',
            ]);

            return redirect()->route('dosen.dashboard', ['modul' => $kode])
                ->with('success_popup', 'Data HKI Berhasil Disimpan! Status: Pending.');
        }

        // 4.C.2: Diseminasi Hasil PkM
        $validated = $request->validate([
            'judul_kegiatan' => ['required', 'string', 'max:255'],
            'sumber_lingkup' => ['required', 'string', 'max:50'],
            'tahun_periode' => ['required', 'string', 'max:100'],
            'link_bukti' => ['nullable', 'string', 'max:255'],
        ]);

        LecturerSubmission::create([
            'user_id' => Auth::id(),
            'kode_tabel' => '4.C.2',
            'nama_modul' => self::MODULES['4.C.2'],
            'judul_kegiatan' => $validated['judul_kegiatan'],
            'sumber_lingkup' => $validated['sumber_lingkup'],
            'tahun_periode' => $validated['tahun_periode'],
            'berkas_bukti' => $fileName,
            'link_bukti' => $validated['link_bukti'] ?? null,
            'status_verifikasi' => 'Pending',
        ]);

        return redirect()->route('dosen.dashboard', ['modul' => '4.C.2'])
            ->with('success_popup', 'Diseminasi Hasil PkM Berhasil Disimpan! Status: Pending.');
    }
}