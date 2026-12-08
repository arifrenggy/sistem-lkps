<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Email mengikuti data asli (dump sistem_lkps.sql) agar dokumentasi
     * dan login tetap sama. Nama tampilan dirapikan agar enak dibaca.
     * Kata sandi semua akun: password
     */
    public function run(): void
    {
        $password = 'password';

        $users = [
            [
                'email' => 'superadmin@admin.com',
                'name' => 'Super Admin',
                'role' => 'staf',
                'is_super_admin' => true,
                'identifier' => null,
                'prodi' => 'Teknik Informatika',
                'academic_status' => null,
                'angkatan' => null,
                'jabatan_fungsional' => 'Administrator Sistem LKPS',
                'jabatan_struktural' => null,
            ],
            [
                'email' => 'dosen@kampus.ac.id',
                'name' => 'Dr. Budi Santoso, M.Kom.',
                'role' => 'dosen',
                'is_super_admin' => false,
                'identifier' => '0614088501',
                'prodi' => 'Teknik Informatika',
                'academic_status' => null,
                'angkatan' => null,
                'jabatan_fungsional' => 'Lektor Kepala',
                'jabatan_struktural' => 'Ketua Laboratorium Riset & AI',
            ],
            [
                'email' => 'kaproditif@kampus.ac.id',
                'name' => 'Kaprodi TIF',
                'role' => 'kaprodi',
                'is_super_admin' => false,
                'identifier' => '0721048702',
                'prodi' => 'Teknik Informatika',
                'academic_status' => null,
                'angkatan' => null,
                'jabatan_fungsional' => 'Lektor',
                'jabatan_struktural' => 'Ketua Program Studi',
            ],
            [
                'email' => 'kaprodiSif@kampus.ac.id',
                'name' => 'Kaprodi SIF',
                'role' => 'kaprodi',
                'is_super_admin' => false,
                'identifier' => '07383',
                'prodi' => 'SIF',
                'academic_status' => null,
                'angkatan' => null,
                'jabatan_fungsional' => 'Ketua Program Studi',
                'jabatan_struktural' => null,
            ],
            [
                'email' => 'staf@kampus.ac.id',
                'name' => 'Staf Akademik',
                'role' => 'staf',
                'is_super_admin' => false,
                'identifier' => '1994031201',
                'prodi' => 'SIF',
                'academic_status' => 'Aktif',
                'angkatan' => null,
                'jabatan_fungsional' => 'Administrasi Prodi',
                'jabatan_struktural' => 'Tata Usaha & Verifikasi Akademik',
            ],
            // Dosen tambahan supaya rekap & etalase publik ada isinya.
            [
                'email' => 'rina.wijaya@kampus.ac.id',
                'name' => 'Rina Wijaya, M.T.',
                'role' => 'dosen',
                'is_super_admin' => false,
                'identifier' => '0725099001',
                'prodi' => 'Teknik Informatika',
                'academic_status' => null,
                'angkatan' => null,
                'jabatan_fungsional' => 'Lektor',
                'jabatan_struktural' => 'Sekretaris Program Studi',
            ],
            [
                'email' => 'andi.pratama@kampus.ac.id',
                'name' => 'Andi Pratama, M.Kom.',
                'role' => 'dosen',
                'is_super_admin' => false,
                'identifier' => '0718119203',
                'prodi' => 'SIF',
                'academic_status' => null,
                'angkatan' => null,
                'jabatan_fungsional' => 'Asisten Ahli',
                'jabatan_struktural' => null,
            ],
            // Akun mahasiswa untuk uji pengajuan mahasiswa.
            [
                'email' => 'mahasiswa@kampus.ac.id',
                'name' => 'Margye E.H.D.R Lelangulu',
                'role' => 'mahasiswa',
                'is_super_admin' => false,
                'identifier' => '230101045',
                'prodi' => 'Teknik Informatika',
                'academic_status' => 'Aktif',
                'angkatan' => 2023,
                'jabatan_fungsional' => null,
                'jabatan_struktural' => null,
            ],
            [
                'email' => 'nurul.fadhilah@kampus.ac.id',
                'name' => 'Nurul Fadhilah',
                'role' => 'mahasiswa',
                'is_super_admin' => false,
                'identifier' => '230101012',
                'prodi' => 'Teknik Informatika',
                'academic_status' => 'Aktif',
                'angkatan' => 2023,
                'jabatan_fungsional' => null,
                'jabatan_struktural' => null,
            ],
            [
                'email' => 'rizky.ramadhan@kampus.ac.id',
                'name' => 'Rizky Ramadhan',
                'role' => 'mahasiswa',
                'is_super_admin' => false,
                'identifier' => '220101033',
                'prodi' => 'SIF',
                'academic_status' => 'Aktif',
                'angkatan' => 2022,
                'jabatan_fungsional' => null,
                'jabatan_struktural' => null,
            ],
        ];

        foreach ($users as $data) {
            $email = $data['email'];
            unset($data['email']);

            $user = User::firstOrNew(['email' => $email]);
            $user->fill($data);
            $user->email = $email;
            // Cast 'hashed' pada model akan meng-hash nilai ini otomatis.
            $user->password = $password;
            $user->save();
        }
    }
}
