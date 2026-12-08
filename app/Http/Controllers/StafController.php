<?php

namespace App\Http\Controllers;

use App\Models\KaprodiSubmission;
use App\Models\LecturerSubmission;
use App\Models\Prodi;
use App\Models\StaffAssignment;
use App\Models\User;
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
            ];
        });

        $allQueue = $lecturerSubs->sortByDesc('created_at')->values();

        $queueStats = [
            'total' => $allQueue->count(),
            'pending' => $allQueue->where('status', 'Pending')->count(),
            'valid' => $allQueue->where('status', 'Approved')->count(),
            'revisi' => $allQueue->where('status', 'Need Revision')->count(),
        ];

        $filteredQueue = $allQueue->filter(function ($row) use ($statusFilter, $search) {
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

            return $matchStatus && $matchSearch;
        })->values();

        $assignments = StaffAssignment::latest()->get();
        $dosenAssignments = $assignments->where('kategori_sdm', 'Dosen (DTPR)')->values();
        $tendikAssignments = $assignments->where('kategori_sdm', '!=', 'Dosen (DTPR)')->values();

        // Rekapitulasi Dokumen untuk Menu "Pantau dan Ekspor" (Menggabungkan Kaprodi & Dosen)
        $kaprodiRecords = KaprodiSubmission::with('user')->get()->map(function($item) {
            return [
                'id' => $item->id,
                'sumber' => 'Kaprodi',
                'pengaju' => $item->user->name ?? 'Kaprodi',
                'judul' => $item->judul_data,
                'periode_tahun' => $item->periode_tahun ?? '-',
                'sub_tabel' => $item->sub_tabel,
                'created_at' => $item->created_at,
            ];
        });

        $dosenRecords = LecturerSubmission::with('user')->get()->map(function($item) {
            return [
                'id' => $item->id,
                'sumber' => 'Dosen',
                'pengaju' => $item->user->name ?? 'Dosen',
                'judul' => $item->judul_kegiatan,
                'periode_tahun' => $item->tahun_akademik ?? '-',
                'sub_tabel' => $item->kode_tabel,
                'created_at' => $item->created_at,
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
        $format = $request->query('format', 'PDF');
        $mhs = User::where('role', 'mahasiswa')->findOrFail($id);

        $fileName = 'Dokumen_' . preg_replace('/[^A-Za-z0-9]/', '_', $mhs->name) . '.' . strtolower($format === 'Excel' ? 'xlsx' : ($format === 'Word' ? 'docx' : 'pdf'));
        
        $content = "LAPORAN DOKUMEN MAHASISWA\n" .
                   "Nama: {$mhs->name}\n" .
                   "NIM: {$mhs->identifier}\n" .
                   "Status: {$mhs->academic_status}\n" .
                   "Format: {$format}\n" .
                   "Tanggal Ekspor: " . date('Y-m-d H:i:s');

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, $fileName);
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
            'tipe' => ['required', 'in:dosen'],
            'id' => ['required', 'integer'],
            'status_verifikasi' => ['required', 'in:Approved,Need Revision,Pending'],
            'catatan_verifikator' => ['nullable', 'string'],
        ]);

        $item = LecturerSubmission::findOrFail($validated['id']);

        $item->update([
            'status_verifikasi' => $validated['status_verifikasi'],
            'catatan_verifikator' => $validated['catatan_verifikator'] ?? null,
        ]);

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
            'password' => ['required', 'string', 'min:6'],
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
            'identifier' => $validated['identifier'] ?: null,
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
            'password' => ['nullable', 'string', 'min:6'],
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
            'identifier' => $validated['identifier'] ?: null,
            'prodi' => $validated['prodi'],
        ];

        if (!empty($validated['password'])) {
            $dataUpdate['password'] = Hash::make($validated['password']);
        }

        $kaprodi->update($dataUpdate);

        return redirect()->route('staf.dashboard', ['tab' => 'kaprodi'])
            ->with('success_popup', 'Akun Kaprodi "' . $validated['name'] . '" berhasil diperbarui.');
    }
}