<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lkps_entries', function (Blueprint $table) {
            // Tahun akademik (TS) saat data diinput, dipakai untuk penyaringan dan rekap.
            $table->string('ts', 12)->nullable()->after('kode_tabel');
        });
    }

    public function down(): void
    {
        Schema::table('lkps_entries', function (Blueprint $table) {
            $table->dropColumn('ts');
        });
    }
};
