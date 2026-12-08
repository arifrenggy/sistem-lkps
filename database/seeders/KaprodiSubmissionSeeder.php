<?php

namespace Database\Seeders;

use App\Models\KaprodiSubmission;
use App\Models\User;
use Illuminate\Database\Seeder;

class KaprodiSubmissionSeeder extends Seeder
{
    /**
     * Penghitung urutan insert. Dipakai untuk memberi created_at yang unik
     * dan naik, supaya urutan "latest()" di landing page selalu sama
     * (TS-2 lebih lama dari TS-1, TS-1 lebih lama dari TS).
     */
    private int $urutan = 0;

    /**
     * Mengisi seluruh sub tabel 2.A.1 - 2.B.6 untuk kedua kaprodi.
     * Kunci khusus yang dibaca landing page (PublicController):
     *  - 2.A.3 : mahasiswa_baru, mahasiswa_aktif, lulus
     *  - 2.B.4 : rata_rata_waktu_tunggu
     *  - 2.B.5 : profesi_infokom, profesi_non_infokom, wirausaha
     */
    public function run(): void
    {
        $kaprodiTif = User::where('email', 'kaproditif@kampus.ac.id')->first();
        $kaprodiSif = User::where('email', 'kaprodiSif@kampus.ac.id')->first();

        if (! $kaprodiTif || ! $kaprodiSif) {
            return;
        }

        $this->seedProdi($kaprodiTif, [
            'label_periode' => ['2024/2025', '2025/2026', '2026/2027'],
            'mahasiswa' => [
                ['baru' => 118, 'aktif' => 402, 'lulus' => 86],
                ['baru' => 124, 'aktif' => 415, 'lulus' => 92],
                ['baru' => 132, 'aktif' => 428, 'lulus' => 95],
            ],
            'masa_tunggu' => '2.8',
            'bidang_kerja' => ['infokom' => 76, 'non_infokom' => 14, 'wirausaha' => 10],
            'kepuasan' => ['Sangat Baik', 88],
        ]);

        $this->seedProdi($kaprodiSif, [
            'label_periode' => ['2024/2025', '2025/2026', '2026/2027'],
            'mahasiswa' => [
                ['baru' => 96, 'aktif' => 312, 'lulus' => 64],
                ['baru' => 102, 'aktif' => 325, 'lulus' => 70],
                ['baru' => 108, 'aktif' => 338, 'lulus' => 72],
            ],
            'masa_tunggu' => '3.1',
            'bidang_kerja' => ['infokom' => 58, 'non_infokom' => 12, 'wirausaha' => 8],
            'kepuasan' => ['Baik', 82],
        ]);
    }

    private function seedProdi(User $kaprodi, array $cfg): void
    {
        $periode = ['TS-2', 'TS-1', 'TS'];

        // 2.A.1 — Data mahasiswa
        $this->simpan($kaprodi, '2.A.1', 'TS', [
            'keterangan' => 'Penerimaan mahasiswa baru jalur reguler, RPL, afirmasi & kebutuhan khusus',
            'jumlah' => $cfg['mahasiswa'][2]['baru'],
        ], 'Approved');

        // 2.A.2 — Keragaman asal mahasiswa
        $this->simpan($kaprodi, '2.A.2', 'TS', [
            'keterangan' => 'Asal daerah: kota, kabupaten sekitar, dan luar provinsi',
            'jumlah' => 18,
        ], 'Pending');

        // 2.A.3 — Kondisi jumlah mahasiswa (3 periode)
        foreach ($periode as $i => $ts) {
            $m = $cfg['mahasiswa'][$i];
            $this->simpan($kaprodi, '2.A.3', $ts, [
                'keterangan' => 'Tahun akademik ' . $cfg['label_periode'][$i],
                'jumlah' => $m['aktif'],
                'mahasiswa_baru' => $m['baru'],
                'mahasiswa_aktif' => $m['aktif'],
                'lulus' => $m['lulus'],
            ], 'Approved');
        }

        // 2.B.1 - 2.B.3
        $this->simpan($kaprodi, '2.B.1', 'TS', [
            'keterangan' => 'Tabel isi pembelajaran: CPL, CPMK & mata kuliah per semester',
            'jumlah' => 1,
        ], 'Approved');

        $this->simpan($kaprodi, '2.B.2', 'TS', [
            'keterangan' => 'Pemetaan CPL dan profil lulusan (PL) seluruh mata kuliah',
            'jumlah' => 1,
        ], 'Approved');

        $this->simpan($kaprodi, '2.B.3', 'TS', [
            'keterangan' => 'Peta pemenuhan CPL program studi',
            'jumlah' => 1,
        ], 'Approved');

        // 2.B.4 — Rata-rata masa tunggu lulusan (bulan)
        $this->simpan($kaprodi, '2.B.4', 'TS', [
            'keterangan' => 'Rata-rata masa tunggu lulusan (bulan)',
            'jumlah' => (float) $cfg['masa_tunggu'],
            'rata_rata_waktu_tunggu' => $cfg['masa_tunggu'],
        ], 'Approved');

        // 2.B.5 — Kesesuaian bidang kerja lulusan
        $bk = $cfg['bidang_kerja'];
        $this->simpan($kaprodi, '2.B.5', 'TS', [
            'keterangan' => 'Kesesuaian bidang kerja lulusan (infokom / non-infokom / wirausaha)',
            'jumlah' => $bk['infokom'] + $bk['non_infokom'] + $bk['wirausaha'],
            'profesi_infokom' => $bk['infokom'],
            'profesi_non_infokom' => $bk['non_infokom'],
            'wirausaha' => $bk['wirausaha'],
        ], 'Approved');

        // 2.B.6 — Kepuasan pengguna lulusan
        [$label, $nilai] = $cfg['kepuasan'];
        $this->simpan($kaprodi, '2.B.6', 'TS', [
            'keterangan' => 'Kepuasan pengguna lulusan: ' . $label,
            'jumlah' => $nilai,
        ], 'Need Revision', 'Mohon lampirkan rekapitulasi kuesioner pengguna lulusan terbaru.');
    }

    private function simpan(
        User $kaprodi,
        string $subTabel,
        string $periode,
        array $detail,
        string $status,
        ?string $catatan = null
    ): void {
        $kodeTabel = str_starts_with($subTabel, '2.A') ? '2.A' : '2.B';

        $submission = KaprodiSubmission::firstOrCreate(
            [
                'user_id' => $kaprodi->id,
                'sub_tabel' => $subTabel,
                'periode_tahun' => $periode,
            ],
            [
                'kode_tabel' => $kodeTabel,
                'judul_data' => self::LABELS[$subTabel] ?? $subTabel,
                'data_detail' => $detail,
                'status_verifikasi' => $status,
                'catatan' => $catatan,
            ]
        );

        $this->urutan++;
        $submission->forceFill([
            'created_at' => now()->subMinutes(1000)->addMinutes($this->urutan),
        ])->saveQuietly();
    }

    private const LABELS = [
        '2.A.1' => '2.A.1 Data Mahasiswa (Penerimaan, Reguler, RPL, Afirmasi & Kebutuhan Khusus)',
        '2.A.2' => '2.A.2 Keragaman Asal Mahasiswa (2024/2025, 2025/2026, 2026/2027)',
        '2.A.3' => '2.A.3 Kondisi Jumlah Mahasiswa (Baru, Aktif, Lulus, DO)',
        '2.B.1' => '2.B.1 Tabel Isi Pembelajaran (CPL, CPMK & Mata Kuliah per Semester)',
        '2.B.2' => '2.B.2 Pemetaan CPL dan Profil Lulusan (PL)',
        '2.B.3' => '2.B.3 Peta Pemenuhan CPL',
        '2.B.4' => '2.B.4 Rata-rata Masa Tunggu Lulusan (Bulan)',
        '2.B.5' => '2.B.5 Kesesuaian Bidang Kerja Lulusan (Infokom / Non-Infokom / Wirausaha)',
        '2.B.6' => '2.B.6 Kepuasan Pengguna Lulusan & Rencana Tindak Lanjut',
    ];
}
