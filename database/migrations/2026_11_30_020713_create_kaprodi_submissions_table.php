<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kaprodi_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kode_tabel', 20); // 2.A atau 2.B
            $table->string('sub_tabel', 50);  // 2.A.1, 2.A.2, 2.A.3, 2.B.1..2.B.6
            $table->string('judul_data');
            $table->string('periode_tahun', 50)->nullable(); // TS-3, TS-2, TS-1, TS, atau tahun lulus
            $table->json('data_detail')->nullable(); // Menyimpan rincian kolom angka/teks per sub-tabel
            $table->string('link_bukti')->nullable();
            $table->string('berkas_bukti')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kaprodi_submissions');
    }
};