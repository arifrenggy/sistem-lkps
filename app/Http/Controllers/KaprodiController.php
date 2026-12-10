<?php

namespace App\Http\Controllers;

use App\Models\KaprodiSubmission;
use App\Models\LecturerSubmission;
use App\Models\StaffAssignment;
use App\Models\StudentSubmission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KaprodiController extends Controller
{
    public const KAPRODI_SUB_TABLES = [
        '2.A.1' => ['kode' => '2.A', 'label' => '2.A.1 Data Mahasiswa (Penerimaan, Reguler, RPL, Afirmasi & Kebutuhan Khusus)'],
        '2.A.2' => ['kode' => '2.A', 'label' => '2.A.2 Keragaman Asal Mahasiswa (2024/2025, 2025/2026, 2026/2027)'],
        '2.A.3' => ['kode' => '2.A', 'label' => '2.A.3 Kondisi Jumlah Mahasiswa (Baru, Aktif, Lulus, DO)'],
        '2.B.1' => ['kode' => '2.B', 'label' => '2.B.1 Tabel Isi Pembelajaran (CPL, CPMK & Mata Kuliah per Semester)'],
        '2.B.2' => ['kode' => '2.B', 'label' => '2.B.2 Pemetaan CPL dan Profil Lulusan (PL)'],
        '2.B.3' => ['kode' => '2.B', 'label' => '2.B.3 Peta Pemenuhan CPL'],
        '2.B.4' => ['kode' => '2.B', 'label' => '2.B.4 Rata-rata Masa Tunggu Lulusan (Bulan)'],
        '2.B.5' => ['kode' => '2.B', 'label' => '2.B.5 Kesesuaian Bidang Kerja Lulusan (Infokom / Non-Infokom / Wirausaha)'],
        '2.B.6' => ['kode' => '2.B', 'label' => '2.B.6 Kepuasan Pengguna Lulusan & Rencana Tindak Lanjut'],
    ];

    public const MONITORED_DOSEN_MODULES = [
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
        $activeMenu = $request->query('menu', 'ringkasan');
        $selectedSubTable = $request->query('sub_tabel', '2.A.1');
        $filterDosenModul = $request->query('dosen_modul', 'SEMUA');

        if (!array_key_exists($selectedSubTable, self::KAPRODI_SUB_TABLES)) {
            $selectedSubTable = '2.A.1';
        }

        if ($filterDosenModul !== 'SEMUA' && !array_key_exists($filterDosenModul, self::MONITORED_DOSEN_MODULES)) {
            $filterDosenModul = 'SEMUA';
        }

        $kaprodiEntries = KaprodiSubmission::with('user')->latest()->get();
        $entries2A = $kaprodiEntries->where('kode_tabel', '2.A')->values();
        $entries2B = $kaprodiEntries->where('kode_tabel', '2.B')->values();

        // MAPPING DATA AGAR SESUAI DENGAN FORMAT VIEW (DETAIL & STATUS)
        $prodiSubmissions = $kaprodiEntries->map(function ($item) {
            $item->detail = $item->data_detail ?? [];
            $item->status_verifikasi = $item->status_verifikasi ?? 'Pending';
            return $item;
        });

        $allDosenSubmissions = LecturerSubmission::with('user')->latest()->get();
        $monitoredDosenSubmissions = $allDosenSubmissions
            ->whereIn('kode_tabel', array_keys(self::MONITORED_DOSEN_MODULES))
            ->values();

        $dosenCountsByModule = [];
        foreach (array_keys(self::MONITORED_DOSEN_MODULES) as $code) {
            $dosenCountsByModule[$code] = $monitoredDosenSubmissions->where('kode_tabel', $code)->count();
        }

        $filteredDosenSubmissions = $filterDosenModul === 'SEMUA'
            ? $monitoredDosenSubmissions
            : $monitoredDosenSubmissions->where('kode_tabel', $filterDosenModul)->values();

        $totalEwmpSks = (float) $monitoredDosenSubmissions
            ->where('kode_tabel', '1.A.4')
            ->sum(fn ($item) => (float) ($item->total_sks ?? 0));

        $totalDanaTridarma = (float) $monitoredDosenSubmissions
            ->whereIn('kode_tabel', ['3.A.2', '4.A.2'])
            ->sum(fn ($item) => (float) ($item->besaran_pendanaan ?? 0));

        // --- PERHITUNGAN TARGET VS CAPAIAN ---
        $targetMandiri = count(self::KAPRODI_SUB_TABLES); // Total 9 tabel prodi (2.A.1 - 2.B.6)
        $capaianMandiri = $prodiSubmissions->unique('sub_tabel')->count();
        $persenMandiri = $targetMandiri > 0 ? min(100, round(($capaianMandiri / $targetMandiri) * 100)) : 0;

        $jumlahDosenAktif = max(1, User::where('role', 'dosen')->count());
        $targetDosen = count(self::MONITORED_DOSEN_MODULES) * $jumlahDosenAktif;
        $capaianDosen = $monitoredDosenSubmissions->count();
        $persenDosen = $targetDosen > 0 ? min(100, round(($capaianDosen / $targetDosen) * 100)) : 0;
        // ------------------------------------

        $dosenUsers = User::where('role', 'dosen')->orderBy('name')->get();
        $mahasiswaUsers = User::where('role', 'mahasiswa')->latest()->get();
        $staffAssignments = StaffAssignment::latest()->get();
        
        $stafUsers = User::where('role', 'staf')->latest()->get();

        $stats = [
            'total_2a' => $entries2A->count(),
            'total_2b' => $entries2B->count(),
            'total_dosen_rekap' => $monitoredDosenSubmissions->count(),
            'total_ewmp_sks' => $totalEwmpSks,
            'total_dana_juta' => $totalDanaTridarma,
            'approved_dosen' => $monitoredDosenSubmissions->where('status_verifikasi', 'Approved')->count(),
            'pending_dosen' => $monitoredDosenSubmissions->where('status_verifikasi', 'Pending')->count(),
            'total_mahasiswa' => $mahasiswaUsers->count(),
            'total_staf_assignment' => $staffAssignments->count(),
            // Metrik Target & Capaian untuk Diagram Visual
            'target_mandiri' => $targetMandiri,
            'capaian_mandiri' => $capaianMandiri,
            'persen_mandiri' => $persenMandiri,
            'target_dosen' => $targetDosen,
            'capaian_dosen' => $capaianDosen,
            'persen_dosen' => $persenDosen,
        ];

        return view('kaprodi.dashboard', [
            'user' => $user,
            'activeMenu' => $activeMenu,
            'selectedSubTable' => $selectedSubTable,
            'filterDosenModul' => $filterDosenModul,
            'kaprodiSubTables' => self::KAPRODI_SUB_TABLES,
            'monitoredDosenModules' => self::MONITORED_DOSEN_MODULES,
            'dosenCountsByModule' => $dosenCountsByModule,
            'kaprodiEntries' => $kaprodiEntries,
            'prodiSubmissions' => $prodiSubmissions,
            'entries2A' => $entries2A,
            'entries2B' => $entries2B,
            'filteredDosenSubmissions' => $filteredDosenSubmissions,
            'dosenUsers' => $dosenUsers,
            'mahasiswaUsers' => $mahasiswaUsers,
            'staffAssignments' => $staffAssignments,
            'stafUsers' => $stafUsers,
            'stats' => $stats,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sub_tabel' => ['required', 'string'],
            'periode_tahun' => ['required', 'string', 'max:100'],
            'link_bukti' => ['nullable', 'string', 'max:255'],
            'berkas_bukti' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png', 'max:10240'],
            'catatan' => ['nullable', 'string'],
            'detail' => ['nullable', 'array'],
        ]);

        if (!array_key_exists($validated['sub_tabel'], self::KAPRODI_SUB_TABLES)) {
            return redirect()->back()->withErrors(['sub_tabel' => 'Sub-tabel tidak valid.']);
        }

        $meta = self::KAPRODI_SUB_TABLES[$validated['sub_tabel']];
        $uploadedFile = $request->file('berkas_bukti');
        $original = $uploadedFile->getClientOriginalName();
        $storedPath = $uploadedFile->storeAs('berkas_kaprodi', Str::random(40) . '.' . $uploadedFile->getClientOriginalExtension(), 'public');

        KaprodiSubmission::create([
            'user_id' => Auth::id(),
            'kode_tabel' => $meta['kode'],
            'sub_tabel' => $validated['sub_tabel'],
            'judul_data' => $meta['label'],
            'periode_tahun' => $validated['periode_tahun'],
            'data_detail' => $validated['detail'] ?? [],
            'link_bukti' => $validated['link_bukti'] ?? null,
            'berkas_bukti' => $storedPath,
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()->route('kaprodi.dashboard', [
            'menu' => 'kelola_data',
            'sub_tabel' => $validated['sub_tabel'],
        ])->with('success_popup', 'Data Berhasil Disimpan!');
    }

    public function showBerkas(string $filename)
    {
        // Nama berkas dibersihkan agar tidak bisa dipakai keluar folder unggahan.
        $nama = basename(str_replace('\\', '/', $filename));
        $this->pastikanBolehLihatBerkas($nama);

        $kandidat = [
            'berkas_kaprodi/' . $nama,
            'berkas_dosen/' . $nama,
            'bukti-lkps/' . $nama,
            'bukti/' . $nama,
            'submissions/' . $nama,
            'uploads/' . $nama,
            'dokumen/' . $nama,
            $nama,
        ];

        foreach ($kandidat as $relatif) {
            if (Storage::disk('public')->exists($relatif)) {
                return Storage::disk('public')->response($relatif);
            }
        }

        abort(404, 'Berkas tidak ditemukan di server.');
    }

    /**
     * Berkas hanya boleh dibuka oleh pemiliknya, kaprodi dari prodi yang sama,
     * staf, atau superadmin.
     */
    private function pastikanBolehLihatBerkas(string $nama): void
    {
        $user = Auth::user();

        if ($user->is_super_admin || in_array($user->role, ['staf', 'superadmin'], true)) {
            return;
        }

        $pola = '%' . addcslashes($nama, '%_\\');
        $pemilikIds = collect([
            KaprodiSubmission::class,
            LecturerSubmission::class,
            StudentSubmission::class,
            \App\Models\LkpsEntry::class,
        ])->flatMap(fn ($model) => $model::where('berkas_bukti', 'like', $pola)->pluck('user_id'))
            ->filter()
            ->unique();

        $boleh = $pemilikIds->contains($user->id)
            || ($user->role === 'kaprodi'
                && User::whereIn('id', $pemilikIds)->where('prodi', $user->prodi)->exists());

        abort_unless($boleh, 404, 'Berkas tidak ditemukan di server.');
    }

    public function storeStafUser(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'staf',
            'prodi' => Auth::user()->prodi ?? 'Teknik Informatika',
            'academic_status' => 'Aktif',
            // Akun yang dibuat kaprodi hanya memakai menu Pantau & Ekspor.
            'akses_terbatas' => true,
        ]);

        return redirect()->route('kaprodi.dashboard', ['menu' => 'kelola_akun'])
            ->with('success_popup', 'Akun Staf "' . $validated['name'] . '" berhasil dibuat.');
    }

    public function updateStafUser(Request $request, User $staf)
    {
        abort_unless($staf->role === 'staf', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $staf->id],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $staf->update($updateData);

        return redirect()->route('kaprodi.dashboard', ['menu' => 'kelola_akun'])
            ->with('success_popup', 'Akun Staf "' . $staf->name . '" berhasil diperbarui.');
    }

    public function update(Request $request, KaprodiSubmission $submission)
    {
        $this->ensureOwner($submission);

        $validated = $request->validate([
            'periode_tahun' => ['required', 'string', 'max:100'],
            'link_bukti' => ['nullable', 'string', 'max:255'],
            'catatan' => ['nullable', 'string'],
            'detail' => ['nullable', 'array'],
            'berkas_bukti' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png', 'max:10240'],
        ]);

        $data = [
            'periode_tahun' => $validated['periode_tahun'],
            'link_bukti' => $validated['link_bukti'] ?? null,
            'catatan' => $validated['catatan'] ?? null,
            'data_detail' => $validated['detail'] ?? ($submission->data_detail ?? []),
        ];

        if ($request->hasFile('berkas_bukti')) {
            $uploadedFile = $request->file('berkas_bukti');
            $original = $uploadedFile->getClientOriginalName();
            $data['berkas_bukti'] = $uploadedFile->storeAs('berkas_kaprodi', Str::random(40) . '.' . $uploadedFile->getClientOriginalExtension(), 'public');

            if ($submission->berkas_bukti) {
                Storage::disk('public')->delete($submission->berkas_bukti);
            }
        }

        $submission->update($data);

        return redirect()->route('kaprodi.dashboard', [
            'menu' => 'kelola_data',
            'sub_tabel' => $submission->sub_tabel,
        ])->with('success_popup', 'Data pengajuan berhasil diperbarui.');
    }

    public function destroy(KaprodiSubmission $submission)
    {
        $this->ensureOwner($submission);

        if ($submission->berkas_bukti) {
            Storage::disk('public')->delete($submission->berkas_bukti);
        }

        $subTabel = $submission->sub_tabel;
        $submission->delete();

        return redirect()->route('kaprodi.dashboard', [
            'menu' => 'kelola_data',
            'sub_tabel' => $subTabel,
        ])->with('success_popup', 'Pengajuan berhasil dihapus.');
    }

    public function storeDosenSubmission(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'identifier' => ['nullable', 'string', 'max:100'],
            'jabatan_fungsional' => ['nullable', 'string', 'max:255'],
            'jabatan_struktural' => ['nullable', 'string', 'max:255'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'dosen',
            'identifier' => ! empty($validated['identifier']) ? $validated['identifier'] : null,
            'prodi' => Auth::user()->prodi ?? 'Teknik Informatika',
            'jabatan_fungsional' => $validated['jabatan_fungsional'] ?? null,
            'jabatan_struktural' => $validated['jabatan_struktural'] ?? null,
        ]);

        return redirect()->route('kaprodi.dashboard', ['menu' => 'kelola_dosen'])
            ->with('success_popup', 'Akun Dosen "' . $validated['name'] . '" berhasil dibuat.');
    }

    public function updateDosenSubmission(Request $request, User $submission)
    {
        abort_unless($submission->role === 'dosen', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $submission->id],
            'password' => ['nullable', 'string', 'min:8'],
            'identifier' => ['nullable', 'string', 'max:100'],
            'jabatan_fungsional' => ['nullable', 'string', 'max:255'],
            'jabatan_struktural' => ['nullable', 'string', 'max:255'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'identifier' => ! empty($validated['identifier']) ? $validated['identifier'] : null,
            'jabatan_fungsional' => $validated['jabatan_fungsional'] ?? null,
            'jabatan_struktural' => $validated['jabatan_struktural'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $submission->update($data);

        return redirect()->route('kaprodi.dashboard', ['menu' => 'kelola_dosen'])
            ->with('success_popup', 'Data Dosen "' . $validated['name'] . '" berhasil diperbarui.');
    }

    public function storeMahasiswa(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'identifier' => ['nullable', 'string', 'max:100'],
            'angkatan' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'academic_status' => ['nullable', 'string', 'max:50'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'mahasiswa',
            'identifier' => ! empty($validated['identifier']) ? $validated['identifier'] : null,
            'prodi' => Auth::user()->prodi ?? 'Teknik Informatika',
            'angkatan' => $validated['angkatan'] ?? null,
            'academic_status' => ! empty($validated['academic_status']) ? $validated['academic_status'] : 'Aktif',
        ]);

        return redirect()->route('kaprodi.dashboard', ['menu' => 'kelola_mahasiswa'])
            ->with('success_popup', 'Akun Mahasiswa "' . $validated['name'] . '" berhasil dibuat.');
    }

    public function updateMahasiswa(Request $request, User $mahasiswa)
    {
        abort_unless($mahasiswa->role === 'mahasiswa', 404);
        abort_unless($mahasiswa->prodi === Auth::user()->prodi, 403, 'Mahasiswa ini terdaftar di prodi lain.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $mahasiswa->id],
            'password' => ['nullable', 'string', 'min:8'],
            'identifier' => ['nullable', 'string', 'max:100'],
            'angkatan' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'academic_status' => ['nullable', 'string', 'max:50'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'identifier' => ! empty($validated['identifier']) ? $validated['identifier'] : null,
            'angkatan' => $validated['angkatan'] ?? null,
            'academic_status' => ! empty($validated['academic_status']) ? $validated['academic_status'] : 'Aktif',
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $mahasiswa->update($data);

        return redirect()->route('kaprodi.dashboard', ['menu' => 'kelola_mahasiswa'])
            ->with('success_popup', 'Data Mahasiswa "' . $validated['name'] . '" berhasil diperbarui.');
    }

    public function updateStudentSubmission(Request $request, StudentSubmission $submission)
    {
        $validated = $request->validate([
            'status_verifikasi' => ['required', 'in:Approved,Need Revision,Pending'],
            'catatan_verifikator' => ['nullable', 'string'],
        ]);

        $submission->update([
            'status_verifikasi' => $validated['status_verifikasi'],
            'catatan_verifikator' => $validated['catatan_verifikator'] ?? null,
        ]);

        return redirect()->route('kaprodi.dashboard', ['menu' => 'kelola_mahasiswa'])
            ->with('success_popup', 'Status pengajuan mahasiswa berhasil diperbarui.');
    }

    private function ensureOwner(KaprodiSubmission $submission): void
    {
        abort_unless(
            (int) $submission->user_id === (int) Auth::id(),
            403,
            'Anda hanya dapat mengubah pengajuan milik sendiri.'
        );
    }
}