<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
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
        'waktu',
    ];

    protected $casts = [
        'status_baca' => 'boolean',
        'waktu'       => 'datetime',
    ];

    // Notifikasi milik akun (user), sama seperti User::notifikasi()
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}