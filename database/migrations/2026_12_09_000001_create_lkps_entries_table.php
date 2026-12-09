<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lkps_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('prodi', 100)->nullable();
            $table->string('kode_tabel', 10);            // 1.A.1 ... 4.C.3
            $table->string('pemilik', 10);               // prodi | dosen
            $table->string('judul', 255)->nullable();    // judul kegiatan/data bila tabel mewajibkan
            $table->json('data')->nullable();            // isi atribut sesuai skema tabel
            $table->string('link_bukti', 500)->nullable();
            $table->string('berkas_bukti', 255)->nullable();
            $table->text('catatan')->nullable();
            $table->string('status', 20)->default('Pending'); // Pending | Revisi | Disetujui
            $table->text('catatan_kaprodi')->nullable();
            $table->timestamps();

            $table->index(['kode_tabel', 'prodi']);
            $table->index(['user_id', 'kode_tabel']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lkps_entries');
    }
};
