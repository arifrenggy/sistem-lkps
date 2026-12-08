<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'is_super_admin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_super_admin')->default(false)->after('role');
            });
        }

        if (!Schema::hasTable('prodis')) {
            Schema::create('prodis', function (Blueprint $table) {
                $table->id();
                $table->string('kode_prodi', 30)->nullable();
                $table->string('nama_prodi');
                $table->string('fakultas')->default('Fakultas Sains dan Teknologi');
                $table->timestamps();
            });

            DB::table('prodis')->insert([
                [
                    'kode_prodi' => 'TI',
                    'nama_prodi' => 'Teknik Informatika',
                    'fakultas' => 'Fakultas Sains dan Teknologi',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('prodis');

        if (Schema::hasColumn('users', 'is_super_admin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('is_super_admin');
            });
        }
    }
};