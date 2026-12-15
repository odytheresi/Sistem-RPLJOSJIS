<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kendaraan extends Model
{
    protected $table = 'kendaraans';
    protected $primaryKey = 'id_kendaraan';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'no_plat',
        'merk',
        'model',
        'kapasitas_baterai',
    ];

    public function pengemudi(): BelongsTo
    {
        return $this->belongsTo(Pengemudi::class, 'user_id', 'user_id');
    }

    public function tipeKonektors(): BelongsToMany
    {
        return $this->belongsToMany(
            TipeKonektor::class,
            'kendaraan_tipe_konektor',
            'id_kendaraan',
            'id_konektor'
        );
    }
    
    public function sesiCharger(): HasMany
    {
        return $this->hasMany(SesiCharger::class, 'id_kendaraan', 'id_kendaraan');
    }
}