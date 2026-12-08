<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffAssignment extends Model
{
    protected $fillable = [
        'kategori_sdm',
        'identifier',
        'nama_lengkap',
        'jabatan_fungsional_atau_peran',
        'jabatan_struktural_atau_unit',
    ];
}