<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $fillable = [
        'pengajuan_sewa_id',
        'periode_ke',
        'tanggal_mulai',
        'tanggal_selesai',
        'tanggal_jatuh_tempo',
        'nominal',
        'status',
        'bukti_transfer',
        'tanggal_transfer',
        'dikonfirmasi_pada',
        'catatan_pemilik',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'tanggal_jatuh_tempo' => 'date',
            'tanggal_transfer' => 'datetime',
            'dikonfirmasi_pada' => 'datetime',
            'nominal' => 'decimal:2',
        ];
    }

    public function pengajuanSewa(): BelongsTo
    {
        return $this->belongsTo(PengajuanSewa::class);
    }
}
