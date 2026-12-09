<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LkpsEntry extends Model
{
    protected $fillable = [
        'user_id',
        'prodi',
        'kode_tabel',
        'pemilik',
        'judul',
        'data',
        'link_bukti',
        'berkas_bukti',
        'catatan',
        'status',
        'catatan_kaprodi',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Skema seluruh tabel LKPS dari config/lkps_tables.php.
     */
    public static function skema(?string $kode = null): array
    {
        $semua = config('lkps_tables');

        return $kode ? ($semua[$kode] ?? []) : $semua;
    }

    /**
     * Daftar kode tabel milik prodi (kaprodi) atau dosen.
     */
    public static function kodeUntuk(string $pemilik): array
    {
        return collect(self::skema())
            ->filter(fn ($t) => ($t['pemilik'] ?? '') === $pemilik)
            ->keys()
            ->all();
    }

    /**
     * Judul entri: ambil dari kolom judul bila ada, kalau tidak dari atribut pertama.
     */
    public function judulTampil(): string
    {
        if (! empty($this->judul)) {
            return $this->judul;
        }

        $data = $this->data ?? [];
        foreach ($data as $nilai) {
            if (is_scalar($nilai) && trim((string) $nilai) !== '') {
                return (string) $nilai;
            }
        }

        return 'Entri ' . $this->kode_tabel;
    }

    public function badgeStatus(): array
    {
        return match ($this->status) {
            'Disetujui' => ['bg-emerald-100 text-emerald-700 border-emerald-200', 'Disetujui'],
            'Revisi' => ['bg-amber-100 text-amber-700 border-amber-200', 'Revisi'],
            default => ['bg-slate-100 text-slate-600 border-slate-200', 'Pending'],
        };
    }
}
