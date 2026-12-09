<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_super_admin',
        'akses_terbatas',
        'identifier',
        'prodi',
        'academic_status',
        'angkatan',
        'jabatan_fungsional',
        'jabatan_struktural',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_super_admin' => 'boolean',
            'akses_terbatas' => 'boolean',
        ];
    }

    public function lecturerSubmissions()
    {
        return $this->hasMany(LecturerSubmission::class);
    }

    public function kaprodiSubmissions()
    {
        return $this->hasMany(KaprodiSubmission::class);
    }
}