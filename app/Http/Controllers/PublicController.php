<?php

namespace App\Http\Controllers;

use App\Models\KaprodiSubmission;
use App\Models\LecturerSubmission;
use App\Models\Prodi;
use App\Models\StaffAssignment;
use App\Models\User;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(\Illuminate\Http\Request $request): View
    {
        // 1. Data Dasar Program Studi, SDM & Mahasiswa
        $prodiList = Prodi::orderBy('nama_prodi')->get();
        $jumlahProdi = $prodiList->count();

        $jumlahDosen = User::where('role', 'dosen')->count();
        $jumlahMahasiswaAktif = User::where('role', 'mahasiswa')
            ->where('academic_status', 'Aktif')
            ->count();
        $jumlahTendik = StaffAssignment::where('kategori_sdm', '!=', 'Dosen (DTPR)')->count();

        // 2. Data Terverifikasi (Approved) dari Dosen (LecturerSubmission)
        $approvedDosen = LecturerSubmission::with('user')
            ->where('status_verifikasi', 'Approved')
            ->latest()
            ->get();

        $totalEwmpSks = (float) $approvedDosen
            ->where('kode_tabel', '1.A.4')
            ->sum(fn ($item) => (float) ($item->total_sks ?? 0));

        $totalDanaPenelitian = (float) $approvedDosen
            ->where('kode_tabel', '3.A.2')
            ->sum(fn ($item) => (float) ($item->besaran_pendanaan ?? 0));

        $totalDanaPkm = (float) $approvedDosen
            ->where('kode_tabel', '4.A.2')
            ->sum(fn ($item) => (float) ($item->besaran_pendanaan ?? 0));

        // 3. Rekap Publikasi (3.C.2) per Kategori (IB, I, S1-S4, T) & Periode (TS-2, TS-1, TS)
        $periods = ['TS-2', 'TS-1', 'TS'];
        $pubCategories = ['IB', 'I', 'S1', 'S2', 'S3', 'S4', 'T'];
        $publikasiItems = $approvedDosen->where('kode_tabel', '3.C.2');

        $publikasiMatrix = [];
        foreach ($pubCategories as $cat) {
            $publikasiMatrix[$cat] = [];
            foreach ($periods as $p) {
                $publikasiMatrix[$cat][] = $publikasiItems
                    ->filter(fn ($row) => strtoupper((string) $row->jenis_hibah) === $cat
                        && str_contains(strtoupper((string) $row->tahun_periode), $p))
                    ->count();
            }
        }

        // 4. Rekap HKI (3.C.3 & 4.C.3) dan Diseminasi PkM (4.C.2) per Periode
        $hkiPerPeriode = [];
        $diseminasiPerPeriode = [];
        foreach ($periods as $p) {
            $hkiPerPeriode[] = $approvedDosen
                ->whereIn('kode_tabel', ['3.C.3', '4.C.3'])
                ->filter(fn ($row) => str_contains(strtoupper((string) $row->tahun_periode), $p))
                ->count();

            $diseminasiPerPeriode[] = $approvedDosen
                ->where('kode_tabel', '4.C.2')
                ->filter(fn ($row) => str_contains(strtoupper((string) $row->tahun_periode), $p))
                ->count();
        }

        // 5. Data KaprodiSubmission (2.A & 2.B)
        $kaprodiAll = KaprodiSubmission::latest()->get();
        $sub2A3 = $kaprodiAll->where('sub_tabel', '2.A.3');
        $sub2B5 = $kaprodiAll->where('sub_tabel', '2.B.5');
        $sub2B4 = $kaprodiAll->where('sub_tabel', '2.B.4')->first();

        // Tren Mahasiswa Baru, Aktif, Lulus dari 2.A.3 (0 bila belum diinput)
        $mhsBaru = [0, 0, 0];
        $mhsAktif = [0, 0, 0];
        $mhsLulus = [0, 0, 0];

        foreach ($periods as $idx => $p) {
            $row = $sub2A3->first(fn ($item) => str_contains(strtoupper((string) $item->periode_tahun), $p));
            if ($row && is_array($row->data_detail)) {
                $mhsBaru[$idx] = (int) ($row->data_detail['mahasiswa_baru'] ?? $mhsBaru[$idx]);
                $mhsAktif[$idx] = (int) ($row->data_detail['mahasiswa_aktif'] ?? $mhsAktif[$idx]);
                $mhsLulus[$idx] = (int) ($row->data_detail['lulus'] ?? $mhsLulus[$idx]);
            }
        }

        // Kesesuaian Bidang Kerja Lulusan (2.B.5)
        $bidangInfokom = 0;
        $bidangNonInfokom = 0;
        $bidangWirausaha = 0;
        foreach ($sub2B5 as $item) {
            $d = $item->data_detail ?? [];
            $bidangInfokom += (int) ($d['profesi_infokom'] ?? 0);
            $bidangNonInfokom += (int) ($d['profesi_non_infokom'] ?? 0);
            $bidangWirausaha += (int) ($d['wirausaha'] ?? 0);
        }
        // Rata-rata Masa Tunggu Lulusan (2.B.4)
        $masaTungguBulan = ($sub2B4 && is_array($sub2B4->data_detail))
            ? ($sub2B4->data_detail['rata_rata_waktu_tunggu'] ?? '0')
            : '0';

        // 6. Capaian Instrumen LKPS (Prodi + Dosen)
        $targetTabelProdi = 9; // 2.A.1 - 2.B.6
        $capaianTabelProdi = $kaprodiAll->unique('sub_tabel')->count();
        $persenCapaianLkps = $targetTabelProdi > 0
            ? min(100, (int) round(($capaianTabelProdi / $targetTabelProdi) * 100))
            : 0;

        // 7. Daftar Publikasi & HKI Terbaru untuk Etalase Publik
        $publikasiTerbaru = $approvedDosen
            ->whereIn('kode_tabel', ['3.C.2', '3.C.3', '4.C.3'])
            ->take(6);

        // 8. Struktur 10 Menu Navigasi + Dropdown
        // 8. Menu navigasi ringkas: lima menu utama (menggabungkan menu sebelumnya)
        $navMenus = [
            [
                'label' => 'Beranda',
                'href' => '#beranda',
                'active' => true,
                'items' => [],
            ],
            [
                'label' => 'Profil',
                'href' => '#profil',
                'items' => [
                    ['title' => 'Visi & Misi Fakultas Sains dan Teknik', 'desc' => 'Visi keilmuan, misi dan diferensiasi misi UPPS', 'href' => '#profil'],
                    ['title' => 'Program Studi di FST', 'desc' => 'Teknik Informatika, Sistem Informasi dan prodi lingkup sains-teknik', 'href' => '#program-studi'],
                    ['title' => 'Struktur Organisasi', 'desc' => 'Dekanat, Ketua Program Studi dan Unit Penjaminan Mutu', 'href' => '#struktur'],
                    ['title' => 'Info Kontak', 'desc' => 'Alamat kampus, surel resmi dan jam layanan', 'href' => '#kontak'],
                ],
            ],
            [
                'label' => 'Data & Mutu',
                'href' => '#visualisasi-data',
                'items' => [
                    ['title' => 'Target dan Pencapaian LKPS', 'desc' => 'Ringkasan capaian indikator per tahun akademik', 'href' => '#visualisasi-data'],
                    ['title' => 'Penelitian dan PkM DTPR', 'desc' => 'Hibah, pendanaan dan luaran (Tabel 3.A.2, 4.A.2)', 'href' => '#visualisasi-data'],
                    ['title' => 'Publikasi dan HKI', 'desc' => 'Publikasi ilmiah dan perolehan HKI (Tabel 3.C.2–3.C.3)', 'href' => '#publikasi'],
                    ['title' => 'Tracer Study Lulusan', 'desc' => 'Masa tunggu dan kesesuaian bidang kerja (Tabel 2.B.4–2.B.5)', 'href' => '#visualisasi-data'],
                ],
            ],
            [
                'label' => 'Layanan',
                'href' => '#layanan',
                'items' => [
                    ['title' => 'Portal Akademik & Sistem LKPS', 'desc' => 'Akses Kaprodi, Dosen (DTPR), Staf dan Verifikator', 'href' => route('login')],
                    ['title' => 'Administrasi Akademik', 'desc' => 'Surat aktif, transkrip dan legalisasi dokumen', 'href' => '#layanan'],
                    ['title' => 'Laboratorium dan Sarpras', 'desc' => 'Reservasi ruang praktikum dan perangkat lunak berlisensi', 'href' => '#layanan'],
                ],
            ],
            [
                'label' => 'Kontak',
                'href' => '#kontak',
                'items' => [],
            ],
        ];

        
        // 9. Target vs Capaian indikator LKPS (disaring menurut TS)
        $daftarTs = \App\Models\LkpsEntry::query()
            ->whereNotNull('ts')
            ->distinct()
            ->orderByDesc('ts')
            ->pluck('ts');

        $awalTs = now()->month >= 9 ? now()->year : now()->year - 1;
        $tsAktif = (string) ($request->query('ts') ?: ($daftarTs->first() ?? ($awalTs . '/' . ($awalTs + 1))));

        $targetPencapaian = collect(config('lkps_target'))->map(function ($cfg, $kode) use ($tsAktif) {
            $capaian = \App\Models\LkpsEntry::where('kode_tabel', $kode)
                ->when($tsAktif !== '', fn ($q) => $q->where('ts', $tsAktif))
                ->count();

            return [
                'kode' => $kode,
                'label' => $cfg['label'],
                'target' => (int) $cfg['target'],
                'capaian' => $capaian,
                'persen' => $cfg['target'] > 0 ? min(100, (int) round($capaian / $cfg['target'] * 100)) : 0,
            ];
        })->values();

        // 10. Jumlah tabel prodi yang sudah terisi pada TS terpilih
        $tabelProdiTerisi = \App\Models\LkpsEntry::where('pemilik', 'prodi')
            ->when($tsAktif !== '', fn ($q) => $q->where('ts', $tsAktif))
            ->distinct('kode_tabel')
            ->count('kode_tabel');

return view('landing', [
            'navMenus' => $navMenus,
            'targetPencapaian' => $targetPencapaian,
            'tsAktif' => $tsAktif,
            'daftarTs' => $daftarTs,
            'tabelProdiTerisi' => $tabelProdiTerisi,
            'prodiList' => $prodiList,
            'heroStats' => [
                'jumlah_prodi' => $jumlahProdi,
                'jumlah_dosen' => $jumlahDosen,
                'jumlah_mahasiswa' => $jumlahMahasiswaAktif,
                'jumlah_tendik' => $jumlahTendik,
                'total_ewmp_sks' => $totalEwmpSks,
                'total_publikasi_hki' => $publikasiItems->count() + array_sum($hkiPerPeriode),
                'masa_tunggu' => $masaTungguBulan,
                'persen_capaian_lkps' => $persenCapaianLkps,
            ],
            'chartData' => [
                'periods' => $periods,
                'publikasiMatrix' => $publikasiMatrix,
                'hkiPerPeriode' => $hkiPerPeriode,
                'diseminasiPerPeriode' => $diseminasiPerPeriode,
                'mhsBaru' => $mhsBaru,
                'mhsAktif' => $mhsAktif,
                'mhsLulus' => $mhsLulus,
                'kesesuaianKerja' => [$bidangInfokom, $bidangNonInfokom, $bidangWirausaha],
                'pendanaanTridarma' => [
                    round($totalDanaPenelitian, 2),
                    round($totalDanaPkm, 2),
                ],
                'capaianLkps' => [
                    $persenCapaianLkps,
                    100 - $persenCapaianLkps,
                ],
            ],
            'publikasiTerbaru' => $publikasiTerbaru,
        ]);
    }
}