<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kendaraan extends Model
{
    protected $table = 'kendaraan';
    protected $primaryKey = 'id_kendaraan';
    public $timestamps = false;

    protected $fillable = [
        'id_pengemudi',
        'no_plat',
        'merk',
        'model',
        'tahun',
        'kapasitas_baterai',
    ];

    public function pengemudi(): BelongsTo
    {
        return $this->belongsTo(Pengemudi::class, 'id_pengemudi', 'id_pengemudi');
    }

    public function tipeKonektors(): BelongsToMany
    {
        return $this->belongsToMany(
            TipeKonektor::class,   // cek nama model di app/Models
            'kendaraan_konektor',  // cek nama tabel penghubung di database
            'id_kendaraan',
            'id_konektor'
        );
    }
       
    public function sesiCharger(): HasMany
    {
        return $this->hasMany(SesiCharger::class, 'id_kendaraan', 'id_kendaraan');
    }
}