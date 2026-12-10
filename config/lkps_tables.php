<?php

/**
 * Skema tabel LKPS (Instrumen LKPS LAM INFOKOM).
 * Satu sumber kebenaran untuk: form input, daftar data, dan menu "Tabel".
 *
 * pemilik : prodi (diisi kaprodi) | dosen (diisi dosen)
 * periode : true bila tabel memakai kolom TS-2 / TS-1 / TS
 * kolom   : key, label, tipe (text|number|textarea|select|link|ts)
 */

return [

    // ==================== Tabel Prodi (kaprodi) ====================

    '1.A.1' => [
        'nama' => 'Pimpinan dan Tupoksi UPPS dan PS',
        'pemilik' => 'prodi',
        'periode' => false,
        'kolom' => [
            ['key' => 'unit_kerja', 'label' => 'Unit Kerja', 'type' => 'select', 'options' => ['UPPS', 'PS']],
            ['key' => 'nama', 'label' => 'Nama', 'type' => 'text'],
            ['key' => 'periode_jabatan', 'label' => 'Periode Jabatan', 'type' => 'text'],
            ['key' => 'pendidikan_terakhir', 'label' => 'Pendidikan Terakhir', 'type' => 'text'],
            ['key' => 'jabatan_fungsional', 'label' => 'Jabatan Fungsional', 'type' => 'text'],
            ['key' => 'tugas_pokok', 'label' => 'Tugas Pokok dan Fungsi', 'type' => 'textarea'],
        ],
    ],

    '1.A.2' => [
        'nama' => 'Sumber Pendanaan UPPS/PS',
        'pemilik' => 'prodi',
        'periode' => true,
        'kolom' => [
            ['key' => 'sumber_pendanaan', 'label' => 'Sumber Pendanaan', 'type' => 'text'],
            ['key' => 'ts2', 'label' => 'TS-2 (juta Rp)', 'type' => 'number'],
            ['key' => 'ts1', 'label' => 'TS-1 (juta Rp)', 'type' => 'number'],
            ['key' => 'ts', 'label' => 'TS (juta Rp)', 'type' => 'number'],
        ],
    ],

    '1.A.3' => [
        'nama' => 'Penggunaan Dana UPPS/PS',
        'pemilik' => 'prodi',
        'periode' => true,
        'kolom' => [
            ['key' => 'jenis_penggunaan', 'label' => 'Jenis Penggunaan Dana', 'type' => 'text'],
            ['key' => 'ts2', 'label' => 'TS-2 (juta Rp)', 'type' => 'number'],
            ['key' => 'ts1', 'label' => 'TS-1 (juta Rp)', 'type' => 'number'],
            ['key' => 'ts', 'label' => 'TS (juta Rp)', 'type' => 'number'],
        ],
    ],

    '2.A.1' => [
        'nama' => 'Data Mahasiswa (Penerimaan, Reguler, RPL, Afirmasi & Kebutuhan Khusus)',
        'pemilik' => 'prodi',
        'periode' => false,
        'kolom' => [
            ['key' => 'ts', 'label' => 'TS (Tahun Akademik)', 'type' => 'text'],
            ['key' => 'daya_tampung', 'label' => 'Daya Tampung', 'type' => 'number'],
            ['key' => 'pendaftar', 'label' => 'Calon Pendaftar: Pendaftar', 'type' => 'number'],
            ['key' => 'pendaftar_afirmasi', 'label' => 'Calon Pendaftar: Afirmasi', 'type' => 'number'],
            ['key' => 'pendaftar_khusus', 'label' => 'Calon Pendaftar: Kebutuhan Khusus', 'type' => 'number'],
            ['key' => 'baru_reguler', 'label' => 'Mahasiswa Baru: Reguler', 'type' => 'number'],
            ['key' => 'baru_afirmasi', 'label' => 'Mahasiswa Baru: Afirmasi', 'type' => 'number'],
            ['key' => 'baru_khusus', 'label' => 'Mahasiswa Baru: Kebutuhan Khusus', 'type' => 'number'],
            ['key' => 'baru_transfer', 'label' => 'Mahasiswa Baru: Transfer', 'type' => 'number'],
            ['key' => 'baru_rpl', 'label' => 'Mahasiswa Baru: RPL', 'type' => 'number'],
            ['key' => 'aktif_reguler', 'label' => 'Mahasiswa Aktif: Reguler', 'type' => 'number'],
            ['key' => 'aktif_afirmasi', 'label' => 'Mahasiswa Aktif: Afirmasi', 'type' => 'number'],
            ['key' => 'aktif_khusus', 'label' => 'Mahasiswa Aktif: Kebutuhan Khusus', 'type' => 'number'],
            ['key' => 'aktif_transfer', 'label' => 'Mahasiswa Aktif: Transfer', 'type' => 'number'],
            ['key' => 'aktif_rpl', 'label' => 'Mahasiswa Aktif: RPL', 'type' => 'number'],
        ],
    ],

    '2.A.2' => [
        'nama' => 'Keragaman Asal Mahasiswa',
        'pemilik' => 'prodi',
        'periode' => true,
        'kolom' => [
            ['key' => 'asal', 'label' => 'Asal Mahasiswa', 'type' => 'select', 'options' => [
                'Kota/Kabupaten sama dengan PS',
                'Kota/Kabupaten lain dalam provinsi',
                'Kota/Kabupaten lain luar provinsi',
                'Luar negeri',
            ]],
            ['key' => 'ts2', 'label' => 'TS-2 (orang)', 'type' => 'number'],
            ['key' => 'ts1', 'label' => 'TS-1 (orang)', 'type' => 'number'],
            ['key' => 'ts', 'label' => 'TS (orang)', 'type' => 'number'],
        ],
    ],

    '2.A.3' => [
        'nama' => 'Kondisi Jumlah Mahasiswa',
        'pemilik' => 'prodi',
        'periode' => false,
        'kolom' => [
            ['key' => 'ts', 'label' => 'TS (Tahun Akademik)', 'type' => 'text'],
            ['key' => 'maba', 'label' => 'Mahasiswa Baru', 'type' => 'number'],
            ['key' => 'aktif', 'label' => 'Mahasiswa Aktif', 'type' => 'number'],
            ['key' => 'lulus', 'label' => 'Lulusan', 'type' => 'number'],
            ['key' => 'do', 'label' => 'Drop Out (DO)', 'type' => 'number'],
            ['key' => 'mengundurkan_diri', 'label' => 'Mengundurkan Diri', 'type' => 'number'],
        ],
    ],

    '2.B.1' => [
        'nama' => 'Isi Pembelajaran (CPL, CPMK & Mata Kuliah per Semester)',
        'pemilik' => 'prodi',
        'periode' => false,
        'kolom' => [
            ['key' => 'mata_kuliah', 'label' => 'Mata Kuliah', 'type' => 'text'],
            ['key' => 'sks', 'label' => 'SKS', 'type' => 'number'],
            ['key' => 'semester', 'label' => 'Semester', 'type' => 'select', 'options' => ['1', '2', '3', '4', '5', '6', '7', '8']],
            ['key' => 'cpl_cpmk', 'label' => 'CPL / CPMK yang Dibebankan', 'type' => 'textarea'],
            ['key' => 'profil_lulusan', 'label' => 'Profil Lulusan (PL1, PL2, dst.)', 'type' => 'text'],
        ],
    ],

    '2.B.2' => [
        'nama' => 'Pemetaan CPL dan Profil Lulusan (PL)',
        'pemilik' => 'prodi',
        'periode' => false,
        'kolom' => [
            ['key' => 'cpl', 'label' => 'Rumusan CPL', 'type' => 'textarea'],
            ['key' => 'pl', 'label' => 'Profil Lulusan yang Dipenuhi', 'type' => 'text'],
        ],
    ],

    '2.B.3' => [
        'nama' => 'Peta Pemenuhan CPL',
        'pemilik' => 'prodi',
        'periode' => false,
        'kolom' => [
            ['key' => 'cpl', 'label' => 'CPL', 'type' => 'text'],
            ['key' => 'cpmk', 'label' => 'CPMK', 'type' => 'text'],
            ['key' => 'semester', 'label' => 'Sebaran Semester', 'type' => 'text'],
        ],
    ],

    '2.B.4' => [
        'nama' => 'Rata-rata Masa Tunggu Lulusan untuk Bekerja Pertama Kali',
        'pemilik' => 'prodi',
        'periode' => false,
        'kolom' => [
            ['key' => 'tahun_lulus', 'label' => 'Tahun Lulus', 'type' => 'text'],
            ['key' => 'jumlah_lulusan', 'label' => 'Jumlah Lulusan', 'type' => 'number'],
            ['key' => 'jumlah_bekerja', 'label' => 'Jumlah Lulusan yang Bekerja', 'type' => 'number'],
            ['key' => 'rata_bulan', 'label' => 'Rata-rata Waktu Tunggu (bulan)', 'type' => 'number'],
        ],
    ],

    '2.B.5' => [
        'nama' => 'Kesesuaian Bidang Kerja Lulusan (Infokom / Non-Infokom / Wirausaha)',
        'pemilik' => 'prodi',
        'periode' => false,
        'kolom' => [
            ['key' => 'tahun_lulus', 'label' => 'Tahun Lulus', 'type' => 'text'],
            ['key' => 'jumlah_lulusan', 'label' => 'Jumlah Lulusan', 'type' => 'number'],
            ['key' => 'infokom', 'label' => 'Bekerja di Bidang Infokom', 'type' => 'number'],
            ['key' => 'non_infokom', 'label' => 'Bekerja di Bidang Non-Infokom', 'type' => 'number'],
            ['key' => 'wirausaha', 'label' => 'Wirausaha', 'type' => 'number'],
        ],
    ],

    '2.B.6' => [
        'nama' => 'Kepuasan Pengguna Lulusan & Rencana Tindak Lanjut',
        'pemilik' => 'prodi',
        'periode' => false,
        'kolom' => [
            ['key' => 'kemampuan', 'label' => 'Jenis Kemampuan', 'type' => 'text'],
            ['key' => 'sangat_baik', 'label' => 'Sangat Baik (%)', 'type' => 'number'],
            ['key' => 'baik', 'label' => 'Baik (%)', 'type' => 'number'],
            ['key' => 'cukup', 'label' => 'Cukup (%)', 'type' => 'number'],
            ['key' => 'kurang', 'label' => 'Kurang (%)', 'type' => 'number'],
            ['key' => 'rencana', 'label' => 'Rencana Tindak Lanjut', 'type' => 'textarea'],
        ],
    ],

    // ==================== Tabel Dosen (DTPR) ====================

    '1.A.4' => [
        'nama' => 'Rata-rata Beban DTPR per Semester (EWMP) pada TS',
        'pemilik' => 'dosen',
        'periode' => false,
        'kolom' => [
            ['key' => 'nama_dtpr', 'label' => 'Nama DTPR', 'type' => 'text'],
            ['key' => 'sks_dtps', 'label' => 'SKS di PS Sendiri (DTPS)', 'type' => 'number'],
            ['key' => 'sks_ps_lain_pt', 'label' => 'SKS di PS Lain dalam PT', 'type' => 'number'],
            ['key' => 'sks_ps_luar', 'label' => 'SKS di PS Lain Luar PT', 'type' => 'number'],
            ['key' => 'sks_penelitian', 'label' => 'SKS Penelitian', 'type' => 'number'],
            ['key' => 'sks_pengabdian', 'label' => 'SKS Pengabdian kepada Masyarakat', 'type' => 'number'],
            ['key' => 'total_sks', 'label' => 'Total SKS', 'type' => 'number'],
        ],
    ],

    '3.A.2' => [
        'nama' => 'Penelitian DTPR, Hibah dan Pembiayaan Penelitian',
        'pemilik' => 'dosen',
        'periode' => true,
        'judul_wajib' => true,
        'kolom' => [
            ['key' => 'nama_dtpr', 'label' => 'Nama DTPR', 'type' => 'text'],
            ['key' => 'judul_penelitian', 'label' => 'Judul Penelitian', 'type' => 'text'],
            ['key' => 'jumlah_mahasiswa', 'label' => 'Jumlah Mahasiswa yang Terlibat', 'type' => 'number'],
            ['key' => 'jenis_hibah', 'label' => 'Jenis Hibah', 'type' => 'text'],
            ['key' => 'sumber_pendanaan', 'label' => 'Sumber Pendanaan (L/N/I)', 'type' => 'select', 'options' => ['Lokal/Wilayah (L)', 'Nasional (N)', 'Internasional (I)']],
            ['key' => 'durasi', 'label' => 'Durasi (tahun)', 'type' => 'number'],
            ['key' => 'dana_ts2', 'label' => 'Dana TS-2 (juta Rp)', 'type' => 'number'],
            ['key' => 'dana_ts1', 'label' => 'Dana TS-1 (juta Rp)', 'type' => 'number'],
            ['key' => 'dana_ts', 'label' => 'Dana TS (juta Rp)', 'type' => 'number'],
        ],
    ],

    '3.A.3' => [
        'nama' => 'Pengembangan DTPR di Bidang Penelitian',
        'pemilik' => 'dosen',
        'periode' => true,
        'kolom' => [
            ['key' => 'jenis_pengembangan', 'label' => 'Jenis Pengembangan', 'type' => 'text'],
            ['key' => 'nama_dtpr', 'label' => 'Nama DTPR', 'type' => 'text'],
            ['key' => 'jumlah_dtpr', 'label' => 'Jumlah DTPR', 'type' => 'number'],
            ['key' => 'ts2', 'label' => 'TS-2', 'type' => 'number'],
            ['key' => 'ts1', 'label' => 'TS-1', 'type' => 'number'],
            ['key' => 'ts', 'label' => 'TS', 'type' => 'number'],
        ],
    ],

    '3.C.2' => [
        'nama' => 'Publikasi Penelitian',
        'pemilik' => 'dosen',
        'periode' => true,
        'judul_wajib' => true,
        'kolom' => [
            ['key' => 'nama_dtpr', 'label' => 'Nama DTPR', 'type' => 'text'],
            ['key' => 'judul_publikasi', 'label' => 'Judul Publikasi', 'type' => 'text'],
            ['key' => 'jenis_publikasi', 'label' => 'Jenis Publikasi (IB/S1-S4/T)', 'type' => 'select', 'options' => [
                'Internasional Bereputasi (IB)', 'Internasional (I)', 'Sinta 1 (S1)', 'Sinta 2 (S2)',
                'Sinta 3 (S3)', 'Sinta 4 (S4)', 'Tidak Terakreditasi (T)',
            ]],
            ['key' => 'tahun_ts2', 'label' => 'Terbit TS-2', 'type' => 'text'],
            ['key' => 'tahun_ts1', 'label' => 'Terbit TS-1', 'type' => 'text'],
            ['key' => 'tahun_ts', 'label' => 'Terbit TS', 'type' => 'text'],
        ],
    ],

    '3.C.3' => [
        'nama' => 'Perolehan HKI (Granted)',
        'pemilik' => 'dosen',
        'periode' => true,
        'judul_wajib' => true,
        'kolom' => [
            ['key' => 'judul', 'label' => 'Judul', 'type' => 'text'],
            ['key' => 'jenis_hki', 'label' => 'Jenis HKI', 'type' => 'text'],
            ['key' => 'nama_dtpr', 'label' => 'Nama DTPR', 'type' => 'text'],
            ['key' => 'tahun_ts2', 'label' => 'Perolehan TS-2', 'type' => 'text'],
            ['key' => 'tahun_ts1', 'label' => 'Perolehan TS-1', 'type' => 'text'],
            ['key' => 'tahun_ts', 'label' => 'Perolehan TS', 'type' => 'text'],
        ],
    ],

    '4.A.2' => [
        'nama' => 'PkM DTPR, Hibah dan Pembiayaan PkM',
        'pemilik' => 'dosen',
        'periode' => true,
        'judul_wajib' => true,
        'kolom' => [
            ['key' => 'nama_dtpr', 'label' => 'Nama DTPR (Ketua PkM)', 'type' => 'text'],
            ['key' => 'judul_pkm', 'label' => 'Judul PkM', 'type' => 'text'],
            ['key' => 'jumlah_mahasiswa', 'label' => 'Jumlah Mahasiswa yang Terlibat', 'type' => 'number'],
            ['key' => 'jenis_hibah', 'label' => 'Jenis Hibah PkM', 'type' => 'text'],
            ['key' => 'sumber_pendanaan', 'label' => 'Sumber Pendanaan (L/N/I)', 'type' => 'select', 'options' => ['Lokal/Wilayah (L)', 'Nasional (N)', 'Internasional (I)']],
            ['key' => 'durasi', 'label' => 'Durasi (tahun)', 'type' => 'number'],
            ['key' => 'dana_ts2', 'label' => 'Dana TS-2 (juta Rp)', 'type' => 'number'],
            ['key' => 'dana_ts1', 'label' => 'Dana TS-1 (juta Rp)', 'type' => 'number'],
            ['key' => 'dana_ts', 'label' => 'Dana TS (juta Rp)', 'type' => 'number'],
        ],
    ],

    '4.C.2' => [
        'nama' => 'Diseminasi Hasil PkM',
        'pemilik' => 'dosen',
        'periode' => true,
        'judul_wajib' => true,
        'kolom' => [
            ['key' => 'nama_dtpr', 'label' => 'Nama DTPR (Ketua)', 'type' => 'text'],
            ['key' => 'judul_pkm', 'label' => 'Judul Hasil PkM', 'type' => 'text'],
            ['key' => 'diseminasi', 'label' => 'Diseminasi (L/N/I)', 'type' => 'select', 'options' => ['Lokal/Wilayah (L)', 'Nasional (N)', 'Internasional (I)']],
            ['key' => 'ts2', 'label' => 'TS-2', 'type' => 'number'],
            ['key' => 'ts1', 'label' => 'TS-1', 'type' => 'number'],
            ['key' => 'ts', 'label' => 'TS', 'type' => 'number'],
        ],
    ],

    '4.C.3' => [
        'nama' => 'Perolehan HKI PkM',
        'pemilik' => 'dosen',
        'periode' => true,
        'judul_wajib' => true,
        'kolom' => [
            ['key' => 'judul', 'label' => 'Judul', 'type' => 'text'],
            ['key' => 'jenis_hki', 'label' => 'Jenis HKI', 'type' => 'text'],
            ['key' => 'nama_dtpr', 'label' => 'Nama DTPR', 'type' => 'text'],
            ['key' => 'tahun_ts2', 'label' => 'Perolehan TS-2', 'type' => 'text'],
            ['key' => 'tahun_ts1', 'label' => 'Perolehan TS-1', 'type' => 'text'],
            ['key' => 'tahun_ts', 'label' => 'Perolehan TS', 'type' => 'text'],
        ],
    ],

];
