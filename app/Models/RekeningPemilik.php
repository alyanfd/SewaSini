<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekeningPemilik extends Model
{
    protected $table = 'rekening_pemilik';

    protected $fillable = [
        'user_id',
        'nama_bank',
        'nama_pemilik_rekening',
        'nomor_rekening',
    ];

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}