<?php

namespace Database\Seeders;

use App\Models\LecturerSubmission;
use App\Models\User;
use Illuminate\Database\Seeder;

class LecturerSubmissionSeeder extends Seeder
{
    /**
     * Pengajuan dosen (DTPR) untuk 8 modul di DosenController::MODULES.
     * Status dibuat bervariasi (Approved / Pending / Need Revision) agar
     * alur verifikasi staf bisa langsung dicoba.
     */
    public function run(): void
    {
        $modul = [
            '1.A.4' => 'Beban Kerja / EWMP',
            '3.A.2' => 'Penelitian DTPR & Hibah',
            '3.A.3' => 'Pengembangan DTPR',
            '3.C.2' => 'Publikasi Penelitian',
            '3.C.3' => 'Perolehan HKI Penelitian',
            '4.A.2' => 'PkM DTPR & Hibah',
            '4.C.2' => 'Diseminasi Hasil PkM',
            '4.C.3' => 'Perolehan HKI PkM',
        ];

        $dosenUtama = User::where('email', 'dosen@kampus.ac.id')->first();
        $dosenRina = User::where('email', 'rina.wijaya@kampus.ac.id')->first();
        $dosenAndi = User::where('email', 'andi.pratama@kampus.ac.id')->first();

        if (! $dosenUtama || ! $dosenRina || ! $dosenAndi) {
            return;
        }

        // ---------- 1.A.4 EWMP ----------
        $detailEwmp = [
            'pengajaran_ps_sendiri' => 9.0,
            'pengajaran_ps_lain' => 3.0,
            'pengajaran_pt_lain' => 0.0,
            'sks_penelitian' => 1.5,
            'sks_pkm' => 0.5,
            'manajemen_ps_sendiri' => 0.5,
            'manajemen_pt_lain' => 0.0,
        ];

        $this->simpan($dosenUtama, [
            'kode_tabel' => '1.A.4',
            'nama_modul' => $modul['1.A.4'],
            'judul_kegiatan' => 'Beban Kerja Dosen (EWMP) — TS (2026/2027) (14.50 SKS)',
            'tahun_periode' => 'TS (2026/2027)',
            'total_sks' => 14.5,
            'detail_ewmp' => $detailEwmp,
            'status_verifikasi' => 'Approved',
        ]);

        $this->simpan($dosenRina, [
            'kode_tabel' => '1.A.4',
            'nama_modul' => $modul['1.A.4'],
            'judul_kegiatan' => 'Beban Kerja Dosen (EWMP) — TS (2026/2027) (12.00 SKS)',
            'tahun_periode' => 'TS (2026/2027)',
            'total_sks' => 12.0,
            'detail_ewmp' => [
                'pengajaran_ps_sendiri' => 8.0,
                'pengajaran_ps_lain' => 2.0,
                'pengajaran_pt_lain' => 0.0,
                'sks_penelitian' => 1.0,
                'sks_pkm' => 0.5,
                'manajemen_ps_sendiri' => 0.5,
                'manajemen_pt_lain' => 0.0,
            ],
            'status_verifikasi' => 'Approved',
        ]);

        // ---------- 3.A.2 Penelitian DTPR & Hibah ----------
        $this->simpan($dosenUtama, [
            'kode_tabel' => '3.A.2',
            'nama_modul' => $modul['3.A.2'],
            'judul_kegiatan' => 'Optimasi Model Deep Learning untuk Deteksi Dini Penyakit Tanaman Padi',
            'tahun_periode' => 'TS (2026/2027)',
            'jumlah_mahasiswa' => 3,
            'jenis_hibah' => 'Nasional (Kemdiktisaintek / DRTPM)',
            'sumber_pendanaan' => 'Kementerian / Pemerintah',
            'sumber_lingkup' => 'N',
            'durasi_tahun' => 2,
            'dana_ts2' => 50000000,
            'dana_ts1' => 45000000,
            'dana_ts' => 50000000,
            'besaran_pendanaan' => 145000000,
            'mitra_kerja_sama' => 'Kelompok Tani Mitra',
            'link_roadmap' => 'https://example.com/roadmap-penelitian-padi',
            'berkas_bukti' => 'berkas_dosen/kontrak-hibah-drtpm-2026.pdf',
            'status_verifikasi' => 'Approved',
        ]);

        $this->simpan($dosenUtama, [
            'kode_tabel' => '3.A.2',
            'nama_modul' => $modul['3.A.2'],
            'judul_kegiatan' => 'Riset Kolaborasi Ketahanan Pangan Wilayah Pesisir',
            'tahun_periode' => 'TS-1 (2025/2026)',
            'jumlah_mahasiswa' => 2,
            'jenis_hibah' => 'Internal Kampus',
            'sumber_pendanaan' => 'Perguruan Tinggi',
            'sumber_lingkup' => 'L',
            'durasi_tahun' => 1,
            'dana_ts2' => 0,
            'dana_ts1' => 15000000,
            'dana_ts' => 0,
            'besaran_pendanaan' => 15000000,
            'status_verifikasi' => 'Need Revision',
            'catatan_verifikator' => 'Mohon lampirkan surat perjanjian penelitian yang sudah ditandatangani LPPM.',
        ]);

        $this->simpan($dosenAndi, [
            'kode_tabel' => '3.A.2',
            'nama_modul' => $modul['3.A.2'],
            'judul_kegiatan' => 'Sistem Rekomendasi Wisata Berbasis Collaborative Filtering',
            'tahun_periode' => 'TS (2026/2027)',
            'jumlah_mahasiswa' => 2,
            'jenis_hibah' => 'Internal Kampus',
            'sumber_pendanaan' => 'Perguruan Tinggi',
            'sumber_lingkup' => 'L',
            'durasi_tahun' => 1,
            'dana_ts2' => 0,
            'dana_ts1' => 0,
            'dana_ts' => 10000000,
            'besaran_pendanaan' => 10000000,
            'status_verifikasi' => 'Approved',
        ]);

        // ---------- 3.A.3 Pengembangan DTPR ----------
        $this->simpan($dosenUtama, [
            'kode_tabel' => '3.A.3',
            'nama_modul' => $modul['3.A.3'],
            'judul_kegiatan' => 'Sertifikasi Profesional Data Science (BNSP)',
            'tahun_periode' => 'TS-1 (2025/2026)',
            'status_verifikasi' => 'Approved',
        ]);

        $this->simpan($dosenRina, [
            'kode_tabel' => '3.A.3',
            'nama_modul' => $modul['3.A.3'],
            'judul_kegiatan' => 'Pelatihan Penyusunan Kurikulum Berbasis OBE',
            'tahun_periode' => 'TS (2026/2027)',
            'status_verifikasi' => 'Pending',
        ]);

        // ---------- 3.C.2 Publikasi Penelitian ----------
        $publikasi = [
            ['Klasifikasi Penyakit Daun Padi Menggunakan CNN EfficientNet', 'S2', 'TS (2026/2027)', 'Approved'],
            ['Segmentasi Citra Medis dengan Arsitektur U-Net Ringan', 'S1', 'TS-1 (2025/2026)', 'Approved'],
            ['Analisis Sentimen Kebijakan Kampus di Media Sosial', 'S4', 'TS-2 (2024/2025)', 'Approved'],
            ['Deteksi Objek Real-time pada Perangkat Tepi', 'I', 'TS (2026/2027)', 'Pending'],
        ];

        foreach ($publikasi as [$judul, $kategori, $periode, $status]) {
            $this->simpan($dosenUtama, [
                'kode_tabel' => '3.C.2',
                'nama_modul' => $modul['3.C.2'],
                'judul_kegiatan' => $judul,
                'jenis_hibah' => $kategori,
                'tahun_periode' => $periode,
                'status_verifikasi' => $status,
            ]);
        }

        $this->simpan($dosenRina, [
            'kode_tabel' => '3.C.2',
            'nama_modul' => $modul['3.C.2'],
            'judul_kegiatan' => 'Evaluasi Usability Aplikasi Layanan Publik Daerah',
            'jenis_hibah' => 'S3',
            'tahun_periode' => 'TS (2026/2027)',
            'status_verifikasi' => 'Approved',
        ]);

        $this->simpan($dosenAndi, [
            'kode_tabel' => '3.C.2',
            'nama_modul' => $modul['3.C.2'],
            'judul_kegiatan' => 'Pemodelan Topik Ulasan Wisata dengan BERT',
            'jenis_hibah' => 'S2',
            'tahun_periode' => 'TS-1 (2025/2026)',
            'status_verifikasi' => 'Approved',
        ]);

        // ---------- 3.C.3 HKI Penelitian ----------
        $this->simpan($dosenUtama, [
            'kode_tabel' => '3.C.3',
            'nama_modul' => $modul['3.C.3'],
            'judul_kegiatan' => 'Paten Sederhana — Sistem Monitoring Tanaman Berbasis IoT',
            'jenis_hibah' => 'Paten Sederhana',
            'tahun_periode' => 'TS (2026/2027)',
            'status_verifikasi' => 'Approved',
        ]);

        // ---------- 4.A.2 PkM DTPR & Hibah ----------
        $this->simpan($dosenUtama, [
            'kode_tabel' => '4.A.2',
            'nama_modul' => $modul['4.A.2'],
            'judul_kegiatan' => 'Pelatihan Literasi Digital bagi UMKM Desa Taimanu',
            'tahun_periode' => 'TS (2026/2027)',
            'jumlah_mahasiswa' => 4,
            'jenis_hibah' => 'Nasional (Kemdiktisaintek / DRTPM)',
            'sumber_pendanaan' => 'Kementerian / Pemerintah',
            'sumber_lingkup' => 'N',
            'durasi_tahun' => 1,
            'dana_ts2' => 0,
            'dana_ts1' => 10000000,
            'dana_ts' => 15000000,
            'besaran_pendanaan' => 25000000,
            'mitra_kerja_sama' => 'Pemerintah Desa Taimanu',
            'status_verifikasi' => 'Approved',
        ]);

        $this->simpan($dosenRina, [
            'kode_tabel' => '4.A.2',
            'nama_modul' => $modul['4.A.2'],
            'judul_kegiatan' => 'Pendampingan Digitalisasi Arsip Sekolah Dasar',
            'tahun_periode' => 'TS-1 (2025/2026)',
            'jumlah_mahasiswa' => 3,
            'jenis_hibah' => 'Internal Kampus',
            'sumber_pendanaan' => 'Perguruan Tinggi',
            'sumber_lingkup' => 'L',
            'durasi_tahun' => 1,
            'dana_ts2' => 0,
            'dana_ts1' => 8000000,
            'dana_ts' => 0,
            'besaran_pendanaan' => 8000000,
            'status_verifikasi' => 'Approved',
        ]);

        // ---------- 4.C.2 Diseminasi Hasil PkM ----------
        $this->simpan($dosenUtama, [
            'kode_tabel' => '4.C.2',
            'nama_modul' => $modul['4.C.2'],
            'judul_kegiatan' => 'Diseminasi Hasil PkM Literasi Digital pada Seminar Nasional',
            'sumber_lingkup' => 'N',
            'tahun_periode' => 'TS (2026/2027)',
            'status_verifikasi' => 'Approved',
        ]);

        $this->simpan($dosenAndi, [
            'kode_tabel' => '4.C.2',
            'nama_modul' => $modul['4.C.2'],
            'judul_kegiatan' => 'Diseminasi Aplikasi Wisata Daerah di Forum Desa Digital',
            'sumber_lingkup' => 'L',
            'tahun_periode' => 'TS-1 (2025/2026)',
            'status_verifikasi' => 'Pending',
        ]);

        // ---------- 4.C.3 HKI PkM ----------
        $this->simpan($dosenUtama, [
            'kode_tabel' => '4.C.3',
            'nama_modul' => $modul['4.C.3'],
            'judul_kegiatan' => 'Hak Cipta — Modul Pelatihan Literasi Digital UMKM',
            'jenis_hibah' => 'Hak Cipta',
            'tahun_periode' => 'TS-1 (2025/2026)',
            'status_verifikasi' => 'Approved',
        ]);
    }

    private function simpan(User $user, array $data): void
    {
        LecturerSubmission::firstOrCreate(
            [
                'user_id' => $user->id,
                'kode_tabel' => $data['kode_tabel'],
                'judul_kegiatan' => $data['judul_kegiatan'],
            ],
            array_merge([
                'jumlah_mahasiswa' => 0,
                'status_verifikasi' => 'Pending',
            ], $data)
        );
    }
}
