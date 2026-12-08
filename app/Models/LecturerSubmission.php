<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LecturerSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kode_tabel',
        'nama_modul',
        'judul_kegiatan',
        'tahun_periode',
        'jumlah_mahasiswa',
        'jenis_hibah',
        'sumber_pendanaan',
        'sumber_lingkup',
        'durasi_tahun',
        'besaran_pendanaan',
        'dana_ts2',
        'dana_ts1',
        'dana_ts',
        'total_sks',
        'detail_ewmp',
        'mitra_kerja_sama',
        'berkas_bukti',
        'link_bukti',
        'link_roadmap',
        'status_verifikasi',
        'catatan_verifikator',
    ];

    protected $casts = [
        'detail_ewmp' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}