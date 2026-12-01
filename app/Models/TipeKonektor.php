<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipeKonektor extends Model
{
    protected $table = 'tipe_konektor';
    protected $primaryKey = 'id_konektor';
    public $timestamps = false;
    protected $fillable = [
        'nm_konektor',
        'jenis_charging',
    ];
    public function kendaraans()
    {
        return $this->belongsToMany(
            Kendaraan::class,
            'kendaraan_tipe_konektor',
            'id_konektor',
            'id_kendaraan'
        );
    }
}
