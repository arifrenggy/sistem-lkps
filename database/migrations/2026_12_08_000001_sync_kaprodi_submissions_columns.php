<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menyelaraskan skema kaprodi_submissions antara instalasi baru (migration)
     * dan database lama (dump sistem_lkps.sql).
     */
    public function up(): void
    {
        if (! Schema::hasColumn('kaprodi_submissions', 'judul_data')) {
            Schema::table('kaprodi_submissions', function (Blueprint $table) {
                $table->string('judul_data')->nullable()->after('sub_tabel');
            });
        }

        if (! Schema::hasColumn('kaprodi_submissions', 'status_verifikasi')) {
            Schema::table('kaprodi_submissions', function (Blueprint $table) {
                $table->string('status_verifikasi')->default('Pending')->after('catatan');
            });
        }

        $labels = [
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

        DB::table('kaprodi_submissions')
            ->whereNull('judul_data')
            ->orderBy('id')
            ->chunkById(100, function ($rows) use ($labels) {
                foreach ($rows as $row) {
                    DB::table('kaprodi_submissions')
                        ->where('id', $row->id)
                        ->update([
                            'judul_data' => $labels[$row->sub_tabel] ?? ('Data ' . $row->sub_tabel),
                        ]);
                }
            });
    }

    public function down(): void
    {
        if (Schema::hasColumn('kaprodi_submissions', 'status_verifikasi')) {
            Schema::table('kaprodi_submissions', function (Blueprint $table) {
                $table->dropColumn('status_verifikasi');
            });
        }
    }
};
