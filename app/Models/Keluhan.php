<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Keluhan extends Model
{
    protected $table = 'keluhan';

    protected $primaryKey = 'id_keluhan';

    // Tabel tidak menggunakan created_at dan updated_at.
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'id_station',
        'id_charger',
        'jenis',
        'subjek',
        'isi_pengaduan',
        'status',
        'tanggapan',
        'waktu_update',
    ];

    protected $casts = [
        'waktu_kirim' => 'datetime',
        'waktu_update' => 'datetime',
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
}