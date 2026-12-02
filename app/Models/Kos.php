<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kos extends Model
{
    protected $table = 'kos';

    protected $fillable = [
        'user_id',
        'nama_kos',
        'deskripsi_singkat',
        'deskripsi',
        'nomor_telepon',
        'harga',
        'lokasi',
        'jumlah_kamar',
        'kamar_tersedia',
        'kategori',
        'foto',
        'fasilitas',
        'aturan',
        'kamar_mandi',
        'periode_sewa',
    ];

    protected function casts(): array
    {
        return [
            'foto' => 'array',
            'fasilitas' => 'array',
            'aturan' => 'array',
            'harga' => 'decimal:2',
        ];
    }

    // Relasi ke akun pemilik kos
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
   public function ulasans(): HasMany
{
    return $this->hasMany(Ulasan::class);
}
}
