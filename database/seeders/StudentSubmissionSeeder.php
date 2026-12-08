<?php

namespace Database\Seeders;

use App\Models\StudentSubmission;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentSubmissionSeeder extends Seeder
{
    public function run(): void
    {
        $margye = User::where('email', 'mahasiswa@kampus.ac.id')->first();
        $nurul = User::where('email', 'nurul.fadhilah@kampus.ac.id')->first();
        $rizky = User::where('email', 'rizky.ramadhan@kampus.ac.id')->first();

        $rows = [
            [
                'user' => $margye,
                'modul' => 'Penelitian',
                'judul' => 'Implementasi Deteksi Citra Berbasis CNN untuk Identifikasi Penyakit Daun',
                'dosen_pembimbing' => 'Dr. Budi Santoso, M.Kom.',
                'tahun_periode' => 'TS (2026/2027)',
                'sumber_dana_atau_mitra' => 'Internal Kampus',
                'status_verifikasi' => 'Approved',
            ],
            [
                'user' => $margye,
                'modul' => 'PkM',
                'judul' => 'Workshop Literasi Keamanan Siber bagi Siswa SMA Negeri 1',
                'dosen_pembimbing' => 'Rina Wijaya, M.T.',
                'tahun_periode' => 'TS (2026/2027)',
                'sumber_dana_atau_mitra' => 'SMAN 1 Kota',
                'status_verifikasi' => 'Need Revision',
                'catatan_verifikator' => 'Mohon unggah ulang surat tugas resmi yang ditandatangani Ketua LPPM beserta daftar hadir peserta.',
            ],
            [
                'user' => $nurul,
                'modul' => 'Prestasi',
                'judul' => 'Juara 2 Hackathon Nasional Kategori Web Development',
                'dosen_pembimbing' => 'Andi Pratama, M.Kom.',
                'tahun_periode' => 'TS-1 (2025/2026)',
                'sumber_dana_atau_mitra' => 'Kemdiktisaintek',
                'status_verifikasi' => 'Approved',
            ],
            [
                'user' => $rizky,
                'modul' => 'MBKM',
                'judul' => 'Magang Bersertifikat di Dinas Komunikasi dan Informatika',
                'dosen_pembimbing' => 'Andi Pratama, M.Kom.',
                'tahun_periode' => 'TS (2026/2027)',
                'sumber_dana_atau_mitra' => 'Diskominfo Provinsi',
                'status_verifikasi' => 'Pending',
            ],
        ];

        foreach ($rows as $row) {
            if (! $row['user']) {
                continue;
            }

            $user = $row['user'];
            unset($row['user']);

            StudentSubmission::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'judul' => $row['judul'],
                ],
                $row
            );
        }
    }
}
