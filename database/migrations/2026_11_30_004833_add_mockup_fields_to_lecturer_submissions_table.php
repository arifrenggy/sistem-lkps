<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lecturer_submissions', function (Blueprint $table) {
            if (!Schema::hasColumn('lecturer_submissions', 'link_bukti')) {
                $table->string('link_bukti')->nullable()->after('berkas_bukti');
            }
            if (!Schema::hasColumn('lecturer_submissions', 'link_roadmap')) {
                $table->string('link_roadmap')->nullable()->after('link_bukti');
            }
            if (!Schema::hasColumn('lecturer_submissions', 'sumber_lingkup')) {
                $table->string('sumber_lingkup', 50)->nullable()->after('sumber_pendanaan');
            }
            if (!Schema::hasColumn('lecturer_submissions', 'dana_ts2')) {
                $table->decimal('dana_ts2', 15, 2)->nullable()->after('besaran_pendanaan');
            }
            if (!Schema::hasColumn('lecturer_submissions', 'dana_ts1')) {
                $table->decimal('dana_ts1', 15, 2)->nullable()->after('dana_ts2');
            }
            if (!Schema::hasColumn('lecturer_submissions', 'dana_ts')) {
                $table->decimal('dana_ts', 15, 2)->nullable()->after('dana_ts1');
            }
            if (!Schema::hasColumn('lecturer_submissions', 'total_sks')) {
                $table->decimal('total_sks', 6, 2)->nullable()->after('dana_ts');
            }
            if (!Schema::hasColumn('lecturer_submissions', 'detail_ewmp')) {
                $table->json('detail_ewmp')->nullable()->after('total_sks');
            }
        });
    }

    public function down(): void
    {
        Schema::table('lecturer_submissions', function (Blueprint $table) {
            $table->dropColumn([
                'link_bukti',
                'link_roadmap',
                'sumber_lingkup',
                'dana_ts2',
                'dana_ts1',
                'dana_ts',
                'total_sks',
                'detail_ewmp',
            ]);
        });
    }
};