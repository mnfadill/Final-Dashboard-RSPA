<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poli extends Model
{
    protected $fillable = [
        'nama_poli',
        'kode_poli',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke kunjungan pasien
     */
    public function kunjunganPasiens(): HasMany
    {
        return $this->hasMany(KunjunganPasien::class);
    }

    /**
     * Scope untuk poli aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
