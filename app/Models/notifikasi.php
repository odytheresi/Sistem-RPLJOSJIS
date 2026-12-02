<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class notifikasi extends Model
{
    protected $table = 'notifikasi';
    protected $primaryKey = 'id_notif';
    public $timestamps = false;
    protected $fillable = [
        'id_user',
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
            'id_user',
            'id_user'
        );
    }
}
