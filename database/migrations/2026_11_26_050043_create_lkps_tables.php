<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom identitas & role pada tabel users bawaan
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('mahasiswa'); // mahasiswa, dosen, staf
            $table->string('identifier')->nullable(); // NIM atau NIDN/NIP
            $table->string('prodi')->default('Teknik Informatika');
            $table->string('academic_status')->nullable(); // Aktif, Cuti, Lulus / Alumni, Non-Aktif
            $table->year('angkatan')->nullable();
            $table->string('jabatan_fungsional')->nullable();
            $table->string('jabatan_struktural')->nullable();
        });

        // Tabel pengajuan mahasiswa (Penelitian, PkM, Prestasi, MBKM)
        Schema::create('student_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('modul'); // Penelitian, PkM, Prestasi, MBKM
            $table->string('judul');
            $table->string('dosen_pembimbing')->nullable();
            $table->string('tahun_periode');
            $table->string('sumber_dana_atau_mitra')->nullable();
            $table->string('berkas_bukti')->nullable();
            $table->string('status_verifikasi')->default('Pending'); // Pending, Approved, Need Revision
            $table->text('catatan_verifikator')->nullable();
            $table->timestamps();
        });

        // Tabel pengajuan tridarma & EWMP dosen (DTPR)
        Schema::create('lecturer_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kode_tabel'); // 1.A.4, 3.A.2, 3.A.3, 3.C.2, 3.C.3, 4.A.2, 4.C.2, 4.C.3
            $table->string('nama_modul');
            $table->string('judul_kegiatan');
            $table->string('tahun_periode');
            $table->integer('jumlah_mahasiswa')->default(0);
            $table->string('jenis_hibah')->nullable();
            $table->string('sumber_pendanaan')->nullable();
            $table->integer('durasi_tahun')->nullable();
            $table->decimal('besaran_pendanaan', 15, 2)->nullable();
            $table->string('mitra_kerja_sama')->nullable();
            $table->string('berkas_bukti')->nullable();
            $table->string('status_verifikasi')->default('Pending');
            $table->text('catatan_verifikator')->nullable();
            $table->timestamps();
        });

        // Tabel penugasan jabatan dosen & tendik oleh staf
        Schema::create('staff_assignments', function (Blueprint $table) {
            $table->id();
            $table->string('kategori_sdm'); // Dosen (DTPR) atau Tendik
            $table->string('identifier'); // NIDN atau NIP/ID
            $table->string('nama_lengkap');
            $table->string('jabatan_fungsional_atau_peran');
            $table->string('jabatan_struktural_atau_unit');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_assignments');
        Schema::dropIfExists('lecturer_submissions');
        Schema::dropIfExists('student_submissions');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'identifier',
                'prodi',
                'academic_status',
                'angkatan',
                'jabatan_fungsional',
                'jabatan_struktural',
            ]);
        });
    }
};