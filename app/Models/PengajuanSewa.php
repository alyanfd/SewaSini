<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PengajuanSewa extends Model
{
    protected $table = 'pengajuan_sewa';

    protected $fillable = [
        'user_id',
        'kos_id',
        'nomor_telepon',
        'tanggal_mulai',
        'durasi_sewa',
        'catatan',
        'status',
        'status_pembatalan',
        'alasan_pembatalan',
        'diajukan_pembatalan_pada',
        'diproses_pembatalan_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'diajukan_pembatalan_pada' => 'datetime',
            'diproses_pembatalan_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kos(): BelongsTo
    {
        return $this->belongsTo(Kos::class);
    }

    public function ulasan(): HasOne
    {
        return $this->hasOne(Ulasan::class);
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }
}
