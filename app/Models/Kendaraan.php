<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $table = 'kendaraans';
    protected $primaryKey = 'id_kendaraan';

    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'no_plat',
        'merk',
        'model',
        'kapasitas_baterai',
    ];

    public function pengemudi()
    {
        return $this->belongsTo(
            Pengemudi::class,
            'id_user',
            'id_user'
        );
    }

    public function tipeKonektors()
    {
        return $this->belongsToMany(
            TipeKonektor::class,
            'kendaraan_tipe_konektor',
            'id_kendaraan',
            'id_konektor'
        );
    }
}
