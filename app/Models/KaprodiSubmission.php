<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KaprodiSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kode_tabel',
        'sub_tabel',
        'judul_data',
        'periode_tahun',
        'data_detail',
        'link_bukti',
        'berkas_bukti',
        'catatan',
        'status_verifikasi',
    ];

    protected $casts = [
        'data_detail' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}