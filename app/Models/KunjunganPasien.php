<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class KunjunganPasien extends Model
{
    protected $fillable = [
        'poli_id',
        'no_rm',
        'nama_pasien',
        'jenis_kunjungan',
        'tanggal_kunjungan',
        'waktu_kunjungan',
        'keluhan',
        'status',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
        'waktu_kunjungan' => 'datetime',
    ];

    /**
     * Relasi ke poli
     */
    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class);
    }

    /**
     * Scope untuk kunjungan hari ini
     */
    public function scopeToday($query)
    {
        return $query->whereDate('tanggal_kunjungan', Carbon::today());
    }

    /**
     * Scope untuk kunjungan kemarin
     */
    public function scopeYesterday($query)
    {
        return $query->whereDate('tanggal_kunjungan', Carbon::yesterday());
    }

    /**
     * Scope untuk kunjungan hari yang sama minggu lalu (7 hari yang lalu)
     * Contoh: Hari ini Selasa → Minggu lalu Selasa
     */
    public function scopeSameDayLastWeek($query)
    {
        return $query->whereDate('tanggal_kunjungan', Carbon::today()->subDays(7));
    }

    /**
     * Scope untuk kunjungan berdasarkan tanggal
     */
    public function scopeByDate($query, $date)
    {
        return $query->whereDate('tanggal_kunjungan', $date);
    }

    /**
     * Scope untuk kunjungan berdasarkan range tanggal
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('tanggal_kunjungan', [$startDate, $endDate]);
    }
}
