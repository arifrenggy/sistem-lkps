<?php

namespace Database\Seeders;

use App\Models\Prodi;
use Illuminate\Database\Seeder;

class ProdiSeeder extends Seeder
{
    public function run(): void
    {
        $prodis = [
            [
                'kode_prodi' => 'TI',
                'nama_prodi' => 'Teknik Informatika',
                'fakultas' => 'Fakultas Sains dan Teknologi',
            ],
            [
                'kode_prodi' => '24',
                'nama_prodi' => 'SIF',
                'fakultas' => 'Fakultas Sains dan Teknik',
            ],
        ];

        foreach ($prodis as $prodi) {
            Prodi::updateOrCreate(
                ['nama_prodi' => $prodi['nama_prodi']],
                $prodi
            );
        }
    }
}
