<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'modul',
        'judul',
        'dosen_pembimbing',
        'tahun_periode',
        'sumber_dana_atau_mitra',
        'berkas_bukti',
        'status_verifikasi',
        'catatan_verifikator',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
