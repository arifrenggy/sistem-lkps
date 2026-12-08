<?php

namespace Database\Seeders;

use App\Models\StaffAssignment;
use Illuminate\Database\Seeder;

class StaffAssignmentSeeder extends Seeder
{
    /**
     * Dipakai halaman "Kelola Jabatan SDM" (staf) dan hitungan tenaga
     * kependidikan di landing page (kategori selain "Dosen (DTPR)").
     */
    public function run(): void
    {
        $rows = [
            // Dosen (DTPR)
            ['Dosen (DTPR)', '0614088501', 'Dr. Budi Santoso, M.Kom.', 'Lektor Kepala', 'Ketua Laboratorium Riset & AI'],
            ['Dosen (DTPR)', '0725099001', 'Rina Wijaya, M.T.', 'Lektor', 'Sekretaris Program Studi'],
            ['Dosen (DTPR)', '0718119203', 'Andi Pratama, M.Kom.', 'Asisten Ahli', 'Dosen Tetap Prodi SIF'],
            ['Dosen (DTPR)', '0708098602', 'Dr. Sitti Nurhaliza, M.Kom.', 'Lektor Kepala', 'Ketua Program Studi TIF'],
            ['Dosen (DTPR)', '0722038801', 'Fajar Hidayat, M.T.', 'Lektor', 'Kepala Laboratorium Jaringan'],
            ['Dosen (DTPR)', '0715129402', 'Yusuf Maulana, M.Kom.', 'Asisten Ahli', 'Dosen Tetap Prodi TIF'],

            // Tenaga kependidikan
            ['Tendik', '199001152015011001', 'Arno Saputra, S.Kom.', 'Administrasi Prodi', 'Tata Usaha & Verifikasi Akademik'],
            ['Tendik', '199205102018012002', 'Sri Wahyuni, A.Md.', 'Laboran', 'Laboratorium Komputer'],
            ['Tendik', '198809212014031003', 'Hendra Gunawan', 'Pustakawan', 'Unit Perpustakaan'],
        ];

        foreach ($rows as [$kategori, $identifier, $nama, $fungsional, $struktural]) {
            StaffAssignment::firstOrCreate(
                ['identifier' => $identifier],
                [
                    'kategori_sdm' => $kategori,
                    'nama_lengkap' => $nama,
                    'jabatan_fungsional_atau_peran' => $fungsional,
                    'jabatan_struktural_atau_unit' => $struktural,
                ]
            );
        }
    }
}
