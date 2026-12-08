<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Urutan penting: prodi & user lebih dulu karena tabel pengajuan
     * punya foreign key ke users.
     */
    public function run(): void
    {
        $this->call([
            ProdiSeeder::class,
            UserSeeder::class,
            StaffAssignmentSeeder::class,
            LecturerSubmissionSeeder::class,
            KaprodiSubmissionSeeder::class,
            StudentSubmissionSeeder::class,
        ]);

        $this->command?->info('Selesai. Semua akun contoh memakai kata sandi: password');
    }
}
