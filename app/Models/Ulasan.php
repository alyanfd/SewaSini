<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ulasan extends Model
{
    protected $table = 'ulasans';

    protected $fillable = [
        'kos_id',
        'user_id',
        'pengajuan_sewa_id',
        'rating',
        'komentar',
        'balasan',
        'dibalas_pada',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'dibalas_pada' => 'datetime',
        ];
    }

    public function kos(): BelongsTo
    {
        return $this->belongsTo(Kos::class);
    }

    public function penyewa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pengajuanSewa(): BelongsTo
    {
        return $this->belongsTo(PengajuanSewa::class);
    }
}
