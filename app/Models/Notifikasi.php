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
        'user_id',
        'jenis',
        'judul',
        'isi',
        'status_baca',
        'waktu',
    ];

    protected $casts = [
        'status_baca' => 'boolean',
        'waktu' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }
}