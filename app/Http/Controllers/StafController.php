<?php

namespace App\Http\Controllers;

use App\Models\KaprodiSubmission;
use App\Models\LecturerSubmission;
use App\Models\Prodi;
use App\Models\StaffAssignment;
use App\Models\User;
use App\Support\DocumentExporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class StafController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = (bool) ($user->is_super_admin ?? false);

        $allowedTabs = ['verifikasi', 'jabatan', 'mahasiswa'];
        if ($isSuperAdmin) {
            $allowedTabs[] = 'kaprodi';
        }

        // Akun staf yang dibuat kaprodi hanya boleh memakai menu Pantau & Ekspor.
        if ($request->user()->akses_terbatas && $request->query('tab') !== 'verifikasi') {
            return redirect()->route('staf.dashboard', ['tab' => 'verifikasi']);
        }

        $tab = in_array($request->query('tab'), $allowedTabs, true)
            ? $request->query('tab')
            : 'verifikasi';

        $statusFilter = $request->query('status', 'Semua');
        $search = trim((string) $request->query('q', ''));
        $sdmTab = in_array($request->query('sdm_tab'), ['dosen', 'tendik'], true)
            ? $request->query('sdm_tab')
            : 'dosen';
            
        // Filter dan sort untuk menu Pantau dan Ekspor
        $tahunFilter = $request->query('tahun_filter', 'Semua');
        $semesterSort = $request->query('semester_sort', 'terbaru');
        $mhsStatusFilter = $request->query('mhs_status', 'Semua');

        // Mengambil data mahasiswa untuk kebutuhan tab mahasiswa & pantau ekspor di dashboard staf
        $mhsQuery = User::where('role', 'mahasiswa');
        if ($mhsStatusFilter !== 'Semua') {
            $mhsQuery->where('academic_status', $mhsStatusFilter);
        }
        if ($search !== '') {
            $mhsQuery->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('identifier', 'like', "%{$search}%");
            });
        }
        $allMahasiswa = $mhsQuery->latest()->get();

        // Mengambil antrean verifikasi dari Dosen
        $lecturerSubs = LecturerSubmission::with('user')->latest()->get()->map(function ($item) {
            $primaryRaw = $item->berkas_bukti ?: ($item->link_bukti ?: $item->link_roadmap);
            $buktiInfo = $this->resolveEvidence($primaryRaw);

            $extraLink = null;
            if ($item->berkas_bukti && $item->link_bukti && preg_match('/^https?:\/\//i', trim($item->link_bukti))) {
                $extraLink = trim($item->link_bukti);
            } elseif ($item->link_roadmap && preg_match('/^https?:\/\//i', trim($item->link_roadmap))) {
                $extraLink = trim($item->link_roadmap);
            }

            return [
                'id' => $item->id,
                'tipe' => 'dosen',
                'pengaju' => $item->user->name ?? 'Dosen (DTPR)',
                'kategori' => $item->kode_tabel . ' • ' . $item->nama_modul,
                'judul' => $item->judul_kegiatan,
                'berkas' => $buktiInfo['label'],
                'bukti_url' => $buktiInfo['url'],
                'bukti_jenis' => $buktiInfo['jenis'],
                'link_tambahan' => $extraLink,
                'status' => $item->status_verifikasi,
                'catatan' => $item->catatan_verifikator,
                'created_at' => $item->created_at,
                // Tahun akademik berjalan dipakai sebagai penanda TS pada antrean.
                'ts' => $this->tahunAkademik($item->created_at),
            ];
        });

        $allQueue = $lecturerSubs->sortByDesc('created_at')->values();

        $queueStats = [
            'total' => $allQueue->count(),
            'pending' => $allQueue->where('status', 'Pending')->count(),
            'valid' => $allQueue->where('status', 'Approved')->count(),
            'revisi' => $allQueue->where('status', 'Need Revision')->count(),
        ];

        $tsFilter = (string) $request->query('ts', '');
        $formatEkspor = (string) $request->query('format', 'PDF');

        $filteredQueue = $allQueue->filter(function ($row) use ($statusFilter, $search, $tsFilter) {
            $matchStatus = match ($statusFilter) {
                'Pending' => $row['status'] === 'Pending',
                'Valid' => $row['status'] === 'Approved',
                'Revisi' => $row['status'] === 'Need Revision',
                default => true,
            };

            $needle = strtolower($search);
            $matchSearch = $search === ''
                || str_contains(strtolower($row['pengaju']), $needle)
                || str_contains(strtolower($row['judul']), $needle)
                || str_contains(strtolower($row['kategori']), $needle);

            $matchTs = $tsFilter === '' || ($row['ts'] ?? '') === $tsFilter;

            return $matchStatus && $matchSearch && $matchTs;
        })->values();

        $daftarTs = $allQueue->pluck('ts')->filter()->unique()->sortDesc()->values();

        $assignments = StaffAssignment::latest()->get();
        $dosenAssignments = $assignments->where('kategori_sdm', 'Dosen (DTPR)')->values();
        $tendikAssignments = $assignments->where('kategori_sdm', '!=', 'Dosen (DTPR)')->values();

        // Rekapitulasi Dokumen untuk Menu "Pantau dan Ekspor" (Menggabungkan Kaprodi & Dosen)
        $kaprodiRecords = KaprodiSubmission::with('user')->get()->map(function($item) {
            return [
                'id' => $item->id,
                'sumber' => 'Kaprodi',
                'pengaju' => $item->user->name ?? 'Kaprodi',
                'judul' => $item->judul_data
                    ?: (\App\Http\Controllers\KaprodiController::KAPRODI_SUB_TABLES[$item->sub_tabel]['label'] ?? $item->sub_tabel),
                'periode_tahun' => $item->periode_tahun ?? '-',
                'sub_tabel' => $item->sub_tabel,
                'created_at' => $item->created_at,
                // Tahun akademik berjalan dipakai sebagai penanda TS pada antrean.
                'ts' => $this->tahunAkademik($item->created_at),
            ];
        });

        $dosenRecords = LecturerSubmission::with('user')->get()->map(function($item) {
            return [
                'id' => $item->id,
                'sumber' => 'Dosen',
                'pengaju' => $item->user->name ?? 'Dosen',
                'judul' => $item->judul_kegiatan,
                'periode_tahun' => $item->tahun_periode ?? '-',
                'sub_tabel' => $item->kode_tabel,
                'created_at' => $item->created_at,
                // Tahun akademik berjalan dipakai sebagai penanda TS pada antrean.
                'ts' => $this->tahunAkademik($item->created_at),
            ];
        });

        $allPantauDocuments = $kaprodiRecords->concat($dosenRecords);

        // Filter Tahun Akademik
        if ($tahunFilter !== 'Semua') {
            $allPantauDocuments = $allPantauDocuments->filter(fn($doc) => str_contains($doc['periode_tahun'], $tahunFilter));
        }

        // Pencarian Dokumen
        if ($search !== '') {
            $needle = strtolower($search);
            $allPantauDocuments = $allPantauDocuments->filter(fn($doc) => 
                str_contains(strtolower($doc['pengaju']), $needle) || 
                str_contains(strtolower($doc['judul']), $needle) || 
                str_contains(strtolower($doc['sub_tabel']), $needle)
            );
        }

        // Sorting berdasarkan Tahun dan Semester atau Terbaru
        if ($semesterSort === 'terbaru') {
            $allPantauDocuments = $allPantauDocuments->sortByDesc('created_at')->values();
        } else {
            $allPantauDocuments = $allPantauDocuments->sort(function ($a, $b) use ($semesterSort) {
                return strcmp($b['periode_tahun'], $a['periode_tahun']);
            })->values();
        }

        $prodiList = Prodi::orderBy('nama_prodi')->get();
        $kaprodiList = $isSuperAdmin
            ? User::where('role', 'kaprodi')->latest()->get()
            : collect();

        return view('staf.dashboard', compact(
            'user',
            'isSuperAdmin',
            'tab',
            'statusFilter',
            'search',
            'sdmTab',
            'tahunFilter',
            'semesterSort',
            'mhsStatusFilter',
            'queueStats',
            'filteredQueue',
            'formatEkspor',
            'tsFilter',
            'daftarTs',
            'assignments',
            'dosenAssignments',
            'tendikAssignments',
            'allPantauDocuments',
            'prodiList',
            'kaprodiList',
            'allMahasiswa'
        ));
    }

    public function exportDocument(Request $request)
    {
        $id = $request->query('id');
        $sumber = strtolower((string) $request->query('sumber', 'mahasiswa'));
        $format = (string) $request->query('format', 'PDF');

        [$title, $rows] = $this->buildExportPayload($sumber, $id);

        [$fileName, $mime, $content] = DocumentExporter::make($format, $title, $rows);

        return response($content, 200, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Content-Length' => (string) strlen($content),
        ]);
    }

    /**
     * Susun data yang akan diekspor sesuai sumber dokumen.
     *
     * @return array{0: string, 1: array<string, mixed>}
     */
    private function buildExportPayload(string $sumber, mixed $id): array
    {
        if ($sumber === 'dosen') {
            $item = LecturerSubmission::with('user')->findOrFail($id);

            return [
                'Pengajuan Dosen ' . $item->kode_tabel,
                [
                    'Kode Tabel' => $item->kode_tabel,
                    'Modul' => $item->nama_modul,
                    'Pengaju' => $item->user->name ?? '-',
                    'Judul Kegiatan' => $item->judul_kegiatan,
                    'Tahun / Periode' => $item->tahun_periode,
                    'Jumlah Mahasiswa' => $item->jumlah_mahasiswa,
                    'Kategori / Jenis' => $item->jenis_hibah,
                    'Sumber Lingkup' => $item->sumber_lingkup,
                    'Total SKS' => $item->total_sks,
                    'Dana TS-2' => $item->dana_ts2,
                    'Dana TS-1' => $item->dana_ts1,
                    'Dana TS' => $item->dana_ts,
                    'Total Pendanaan' => $item->besaran_pendanaan,
                    'Link Bukti' => $item->link_bukti,
                    'Link Roadmap' => $item->link_roadmap,
                    'Status Verifikasi' => $item->status_verifikasi,
                    'Catatan Verifikator' => $item->catatan_verifikator,
                    'Berkas Bukti' => $item->berkas_bukti,
                ],
            ];
        }

        if ($sumber === 'kaprodi') {
            $item = KaprodiSubmission::with('user')->findOrFail($id);
            $detail = is_array($item->data_detail) ? $item->data_detail : [];

            return [
                'Pengajuan Kaprodi ' . $item->sub_tabel,
                [
                    'Sub Tabel' => $item->sub_tabel,
                    'Judul Data' => $item->judul_data,
                    'Pengaju' => $item->user->name ?? '-',
                    'Periode Tahun' => $item->periode_tahun,
                    'Rincian' => $detail ? json_encode($detail, JSON_UNESCAPED_UNICODE) : null,
                    'Catatan' => $item->catatan,
                    'Link Bukti' => $item->link_bukti,
                    'Status Verifikasi' => $item->status_verifikasi ?? 'Pending',
                    'Berkas Bukti' => $item->berkas_bukti,
                ],
            ];
        }

        $mhs = User::where('role', 'mahasiswa')->findOrFail($id);

        return [
            'Dokumen Mahasiswa ' . $mhs->name,
            [
                'Nama' => $mhs->name,
                'NIM' => $mhs->identifier,
                'Program Studi' => $mhs->prodi,
                'Angkatan' => $mhs->angkatan,
                'Status Akademik' => $mhs->academic_status,
                'Email' => $mhs->email,
            ],
        ];
    }

    private function resolveEvidence(?string $raw): array
    {
        if (!$raw || trim($raw) === '') {
            return [
                'label' => '-',
                'url' => null,
                'jenis' => 'none',
            ];
        }

        $trimmed = trim($raw);

        if (preg_match('/^https?:\/\//i', $trimmed)) {
            $lower = strtolower($trimmed);
            $jenis = preg_match('/\.(jpg|jpeg|png|gif|webp)(\?|$)/i', $lower)
                ? 'image'
                : (preg_match('/\.pdf(\?|$)/i', $lower) ? 'pdf' : 'link');

            return [
                'label' => $trimmed,
                'url' => $trimmed,
                'jenis' => $jenis,
            ];
        }

        $cleanPath = ltrim(preg_replace('/^(storage\/|public\/)/', '', $trimmed), '/');
        $baseName = basename($cleanPath);
        $ext = strtolower(pathinfo($cleanPath, PATHINFO_EXTENSION));
        $jenis = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)
            ? 'image'
            : ($ext === 'pdf' ? 'pdf' : 'file');

        $candidatePaths = array_values(array_unique(array_filter([
            $cleanPath,
            'berkas_dosen/' . $baseName,
            'berkas_kaprodi/' . $baseName,
            'bukti-lkps/' . $baseName,
            'bukti/' . $baseName,
            'submissions/' . $baseName,
            'uploads/' . $baseName,
            'dokumen/' . $baseName,
            $baseName,
        ])));

        foreach ($candidatePaths as $relPath) {
            if (Storage::disk('public')->exists($relPath)) {
                return [
                    'label' => $baseName ?: $trimmed,
                    'url' => Storage::url($relPath),
                    'jenis' => $jenis,
                ];
            }
        }

        if (file_exists(public_path($cleanPath))) {
            return [
                'label' => $baseName ?: $trimmed,
                'url' => asset($cleanPath),
                'jenis' => $jenis,
            ];
        }

        return [
            'label' => $baseName ?: $trimmed,
            'url' => asset('storage/' . $cleanPath),
            'jenis' => $jenis,
        ];
    }

    public function verifySubmission(Request $request)
    {
        $validated = $request->validate([
            'tipe' => ['required', 'in:dosen,kaprodi'],
            'id' => ['required', 'integer'],
            'status_verifikasi' => ['required', 'in:Approved,Need Revision,Pending'],
            'catatan_verifikator' => ['nullable', 'string'],
        ]);

        if ($validated['tipe'] === 'kaprodi') {
            $item = KaprodiSubmission::findOrFail($validated['id']);
            $item->update([
                'status_verifikasi' => $validated['status_verifikasi'],
                'catatan' => $validated['catatan_verifikator'] ?? $item->catatan,
            ]);
        } else {
            $item = LecturerSubmission::findOrFail($validated['id']);
            $item->update([
                'status_verifikasi' => $validated['status_verifikasi'],
                'catatan_verifikator' => $validated['catatan_verifikator'] ?? null,
            ]);
        }

        return redirect()->route('staf.dashboard', ['tab' => 'verifikasi'])
            ->with('success_popup', 'Verifikasi Berhasil Disimpan! Status berkas diperbarui menjadi "' . $validated['status_verifikasi'] . '".');
    }

    public function storeAssignment(Request $request)
    {
        $validated = $request->validate([
            'kategori_sdm' => ['required', 'string', 'max:100'],
            'identifier' => ['required', 'string', 'max:100'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'jabatan_fungsional_atau_peran' => ['required', 'string', 'max:255'],
            'jabatan_struktural_atau_unit' => ['required', 'string', 'max:255'],
        ]);

        StaffAssignment::create($validated);

        return redirect()->route('staf.dashboard', ['tab' => 'jabatan'])
            ->with('success_popup', 'Penugasan Jabatan Ditambahkan! ' . $validated['nama_lengkap'] . ' ditetapkan sebagai ' . $validated['jabatan_fungsional_atau_peran'] . '.');
    }

    public function updateAssignment(Request $request, StaffAssignment $assignment)
    {
        $validated = $request->validate([
            'kategori_sdm' => ['required', 'string', 'max:100'],
            'identifier' => ['required', 'string', 'max:100'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'jabatan_fungsional_atau_peran' => ['required', 'string', 'max:255'],
            'jabatan_struktural_atau_unit' => ['required', 'string', 'max:255'],
        ]);

        $assignment->update($validated);

        return redirect()->route('staf.dashboard', ['tab' => 'jabatan'])
            ->with('success_popup', 'Jabatan SDM Berhasil Diperbarui! Perubahan data ' . $validated['nama_lengkap'] . ' telah disimpan.');
    }

    public function destroyAssignment(StaffAssignment $assignment)
    {
        $nama = $assignment->nama_lengkap;
        $assignment->delete();

        return redirect()->route('staf.dashboard', ['tab' => 'jabatan'])
            ->with('success_popup', 'Penugasan Jabatan Dihapus! Data ' . $nama . ' berhasil dihapus.');
    }

    public function storeProdi(Request $request)
    {
        abort_unless((bool) Auth::user()->is_super_admin, 403, 'Hanya Staf Superadmin yang dapat menambah Prodi.');

        $validated = $request->validate([
            'kode_prodi' => ['nullable', 'string', 'max:30'],
            'nama_prodi' => ['required', 'string', 'max:255', 'unique:prodis,nama_prodi'],
            'fakultas' => ['nullable', 'string', 'max:255'],
        ]);

        Prodi::create([
            'kode_prodi' => $validated['kode_prodi'] ?: null,
            'nama_prodi' => $validated['nama_prodi'],
            'fakultas' => $validated['fakultas'] ?: 'Fakultas Sains dan Teknologi',
        ]);

        return redirect()->route('staf.dashboard', ['tab' => 'kaprodi'])
            ->with('success_popup', 'Program Studi "' . $validated['nama_prodi'] . '" berhasil ditambahkan.');
    }

    public function storeKaprodi(Request $request)
    {
        abort_unless((bool) Auth::user()->is_super_admin, 403, 'Hanya Staf Superadmin yang dapat membuat akun Kaprodi.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'identifier' => ['nullable', 'string', 'max:100'],
            'prodi' => ['required', 'string', 'max:255'],
        ]);

        Prodi::firstOrCreate(
            ['nama_prodi' => $validated['prodi']],
            ['fakultas' => 'Fakultas Sains dan Teknologi']
        );

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'kaprodi',
            'is_super_admin' => false,
            'identifier' => ! empty($validated['identifier']) ? $validated['identifier'] : null,
            'prodi' => $validated['prodi'],
            'jabatan_fungsional' => 'Ketua Program Studi',
        ]);

        return redirect()->route('staf.dashboard', ['tab' => 'kaprodi'])
            ->with('success_popup', 'Akun Kaprodi untuk prodi "' . $validated['prodi'] . '" berhasil dibuat.');
    }

    public function updateKaprodi(Request $request, User $kaprodi)
    {
        abort_unless((bool) Auth::user()->is_super_admin, 403, 'Hanya Staf Superadmin yang dapat mengubah akun Kaprodi.');
        abort_unless($kaprodi->role === 'kaprodi', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $kaprodi->id],
            'password' => ['nullable', 'string', 'min:8'],
            'identifier' => ['nullable', 'string', 'max:100'],
            'prodi' => ['required', 'string', 'max:255'],
        ]);

        Prodi::firstOrCreate(
            ['nama_prodi' => $validated['prodi']],
            ['fakultas' => 'Fakultas Sains dan Teknologi']
        );

        $dataUpdate = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'identifier' => ! empty($validated['identifier']) ? $validated['identifier'] : null,
            'prodi' => $validated['prodi'],
        ];

        if (!empty($validated['password'])) {
            $dataUpdate['password'] = Hash::make($validated['password']);
        }

        $kaprodi->update($dataUpdate);

        return redirect()->route('staf.dashboard', ['tab' => 'kaprodi'])
            ->with('success_popup', 'Akun Kaprodi "' . $validated['name'] . '" berhasil diperbarui.');
    }

    public function storeMahasiswa(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'identifier' => ['nullable', 'string', 'max:100'],
            'prodi' => ['required', 'string', 'max:255'],
            'angkatan' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'academic_status' => ['nullable', 'string', 'max:50'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'mahasiswa',
            'identifier' => ! empty($validated['identifier']) ? $validated['identifier'] : null,
            'prodi' => $validated['prodi'],
            'angkatan' => $validated['angkatan'] ?? null,
            'academic_status' => ! empty($validated['academic_status']) ? $validated['academic_status'] : 'Aktif',
        ]);

        return redirect()->route('staf.dashboard', ['tab' => 'mahasiswa'])
            ->with('success_popup', 'Akun Mahasiswa "' . $validated['name'] . '" berhasil dibuat.');
    }

    public function updateMahasiswa(Request $request, User $mahasiswa)
    {
        abort_unless($mahasiswa->role === 'mahasiswa', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $mahasiswa->id],
            'password' => ['nullable', 'string', 'min:8'],
            'identifier' => ['nullable', 'string', 'max:100'],
            'prodi' => ['required', 'string', 'max:255'],
            'angkatan' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'academic_status' => ['nullable', 'string', 'max:50'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'identifier' => ! empty($validated['identifier']) ? $validated['identifier'] : null,
            'prodi' => $validated['prodi'],
            'angkatan' => $validated['angkatan'] ?? null,
            'academic_status' => ! empty($validated['academic_status']) ? $validated['academic_status'] : 'Aktif',
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $mahasiswa->update($data);

        return redirect()->route('staf.dashboard', ['tab' => 'mahasiswa'])
            ->with('success_popup', 'Data Mahasiswa "' . $validated['name'] . '" berhasil diperbarui.');
    }

    public function destroyMahasiswa(User $mahasiswa)
    {
        abort_unless($mahasiswa->role === 'mahasiswa', 404);

        $nama = $mahasiswa->name;
        $mahasiswa->delete();

        return redirect()->route('staf.dashboard', ['tab' => 'mahasiswa'])
            ->with('success_popup', 'Akun Mahasiswa "' . $nama . '" berhasil dihapus.');
    }

    /**
     * Tahun akademik (TS) dari sebuah tanggal: pergantian tahun akademik tiap September.
     */
    private function tahunAkademik($tanggal): string
    {
        $d = $tanggal instanceof \Carbon\Carbon ? $tanggal : \Carbon\Carbon::parse($tanggal);
        $awal = $d->month >= 9 ? $d->year : $d->year - 1;

        return $awal . '/' . ($awal + 1);
    }
}
