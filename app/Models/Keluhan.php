<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Keluhan extends Model
{
    protected $table = 'keluhan';

    protected $primaryKey = 'id_keluhan';

    protected $fillable = [
        'id_pengemudi',
        'id_station',
        'id_charger',
        'id_sesi',
        'isi_keluhan',
        'status',
    ];

    protected $casts = [
        'dibalas_at' => 'datetime',
    ];

    public function station(): BelongsTo
    {
        return $this->belongsTo(
            ChargingStation::class,
            'id_station',
            'id_station'
        );
    }

    public function perbaikan(): HasMany
    {
        return $this->hasMany(
            Perbaikan::class,
            'id_keluhan',
            'id_keluhan'
        );
    }

    /*
     * Kompatibilitas untuk view pengemudi yang masih memakai nama kolom lama
     * (waktu_kirim, isi_pengaduan, jenis, subjek). Hapus kalau view sudah diganti.
     */
    public function getWaktuKirimAttribute()
    {
        return $this->created_at;
    }

    public function getIsiPengaduanAttribute(): ?string
    {
        return $this->isi_keluhan;
    }

    public function getJenisAttribute(): string
    {
        return 'keluhan';
    }

    public function getSubjekAttribute(): string
    {
        return 'Keluhan Stasiun';
    }
}