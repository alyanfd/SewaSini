<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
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
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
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
}