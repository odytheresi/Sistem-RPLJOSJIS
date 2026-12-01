<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Keluhan extends Model
{
    protected $table = 'keluhan';
    protected $primaryKey = 'id_keluhan';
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
        'waktu_kirim',
        'waktu_update',
    ];

    protected $casts = [
        'waktu_kirim' => 'datetime',
        'waktu_update' => 'datetime',
    ];
}