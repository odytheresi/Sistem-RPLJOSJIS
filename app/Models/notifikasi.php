<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class notifikasi extends Model
{
    protected $table = 'notifikasi';
    protected $primaryKey = 'id_notif';
    public $timestamps = false;
    protected $fillable = [
        'user_id',
        'jenis',
        'judul',
        'isi',
        'status_baca',
        'waktu'
    ];
    protected $casts = [
        'status_baca' => 'boolean',
        'waktu' => 'datetime'
    ];
    public function pengemudi(): BelongsTo
    {
        return $this->belongsTo(
            Pengemudi::class,
            'user_id',
            'user_id'
        );
    }
}
