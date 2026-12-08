<?php

namespace Database\Seeders;

use App\Models\LecturerSubmission;
use App\Models\Prodi;
use App\Models\StaffAssignment;
use App\Models\StudentSubmission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Prodi::firstOrCreate(
            ['nama_prodi' => 'Teknik Informatika'],
            ['kode_prodi' => 'TI', 'fakultas' => 'Fakultas Sains dan Teknologi']
        );

        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@admin.com'],
            ['name' => 'Super Admin', 'password' => Hash::make('password123')]
        );

        // forceFill agar role & hak akses tetap benar meski akun sudah ada.
        $superAdmin->forceFill([
            'role' => 'staf',
            'is_super_admin' => true,
            'prodi' => $superAdmin->prodi ?: 'Teknik Informatika',
            'jabatan_fungsional' => $superAdmin->jabatan_fungsional ?: 'Administrator Sistem LKPS',
        ])->save();

        $kaprodi = User::firstOrCreate(
            ['email' => 'kaprodi@kampus.ac.id'],
            ['name' => 'Ketua Program Studi', 'password' => Hash::make('password123')]
        );

        $kaprodi->forceFill([
            'role' => 'kaprodi',
            'identifier' => $kaprodi->identifier ?: '0712345678',
            'prodi' => $kaprodi->prodi ?: 'Teknik Informatika',
            'jabatan_fungsional' => $kaprodi->jabatan_fungsional ?: 'Ketua Program Studi',
        ])->save();

        $mahasiswa = User::firstOrCreate(
            ['email' => 'mahasiswa@kampus.ac.id'],
            [
                'name' => 'Margye E.H.D.R Lelangulu',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
                'identifier' => '230101045',
                'prodi' => 'Teknik Informatika',
                'academic_status' => 'Aktif',
                'angkatan' => 2023,
            ]
        );

        $dosen = User::firstOrCreate(
            ['email' => 'dosen@kampus.ac.id'],
            [
                'name' => 'Dr. Budi Santoso, M.Kom.',
                'password' => Hash::make('password123'),
                'role' => 'dosen',
                'identifier' => '0614088501',
                'prodi' => 'Teknik Informatika',
                'jabatan_fungsional' => 'Lektor Kepala',
                'jabatan_struktural' => 'Ketua Laboratorium Riset & AI',
            ]
        );

        User::firstOrCreate(
            ['email' => 'staf@kampus.ac.id'],
            [
                'name' => 'Arno Saputra, S.Kom.',
                'password' => Hash::make('password123'),
                'role' => 'staf',
                'identifier' => '1994031201',
                'prodi' => 'Teknik Informatika',
                'jabatan_fungsional' => 'Administrasi Prodi',
                'jabatan_struktural' => 'Tata Usaha & Verifikasi Akademik',
            ]
        );

        if (StudentSubmission::count() === 0) {
            StudentSubmission::create([
                'user_id' => $mahasiswa->id,
                'modul' => 'Penelitian',
                'judul' => 'Implementasi Deteksi Citra Berbasis CNN',
                'dosen_pembimbing' => 'Dr. Budi Santoso, M.Kom.',
                'tahun_periode' => '2025',
                'sumber_dana_atau_mitra' => 'Internal Kampus',
                'berkas_bukti' => 'SK_Penelitian_Mahasiswa.pdf',
                'status_verifikasi' => 'Approved',
            ]);

            StudentSubmission::create([
                'user_id' => $mahasiswa->id,
                'modul' => 'PkM',
                'judul' => 'Workshop Literasi Keamanan Siber bagi Siswa SMA Negeri 1',
                'dosen_pembimbing' => 'Rina Wijaya, M.T.',
                'tahun_periode' => '2026',
                'sumber_dana_atau_mitra' => 'SMAN 1 Kota',
                'berkas_bukti' => 'Dokumentasi_Sertifikat_PkM.pdf',
                'status_verifikasi' => 'Need Revision',
                'catatan_verifikator' => 'Mohon unggah ulang Surat Tugas resmi yang sudah ditandatangani Ketua LPPM beserta daftar hadir peserta.',
            ]);
        }

        if (LecturerSubmission::count() === 0) {
            LecturerSubmission::create([
                'user_id' => $dosen->id,
                'kode_tabel' => '3.A.2',
                'nama_modul' => 'Penelitian DTPR, Hibah, & Pembiayaan',
                'judul_kegiatan' => 'Optimasi Model Deep Learning untuk Deteksi Dini Penyakit Tanaman Padi',
                'tahun_periode' => '2025 (2 Tahun)',
                'jumlah_mahasiswa' => 3,
                'jenis_hibah' => 'Nasional (Kemdiktisaintek / DRTPM)',
                'sumber_pendanaan' => 'Kementerian / Pemerintah',
                'durasi_tahun' => 2,
                'besaran_pendanaan' => 145000000,
                'mitra_kerja_sama' => 'Kelompok Tani Mitra',
                'berkas_bukti' => 'Kontrak_Hibah_DRTPM_2025.pdf',
                'status_verifikasi' => 'Approved',
            ]);
        }

        if (StaffAssignment::count() === 0) {
            StaffAssignment::create([
                'kategori_sdm' => 'Dosen (DTPR)',
                'identifier' => '0014058502',
                'nama_lengkap' => 'Dr. Budi Santoso, M.Kom.',
                'jabatan_fungsional_atau_peran' => 'Lektor Kepala',
                'jabatan_struktural_atau_unit' => 'Ketua Laboratorium Riset & AI',
            ]);
        }
    }
}