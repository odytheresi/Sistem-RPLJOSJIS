<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Profil pengemudi. Akun login ada di tabel `user` (role pengemudi),
 * model ini hanya menyimpan data profil dan terhubung lewat user_id.
 */
class Pengemudi extends Model
{
    protected $table = 'pengemudi';
    protected $primaryKey = 'user_id';
    public $timestamps = false;

    // Tabel punya created_at & updated_at, jadi timestamps dibiarkan aktif.

    protected $fillable = [
        'user_id',
        'nma_user',
        'no_hp',
        'no_sim',
        'email',
        'pass',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function kendaraan(): HasMany
    {
        return $this->hasMany(Kendaraan::class, 'user_id', 'user_id');
    }

    public function keluhan(): HasMany
    {
        return $this->hasMany(Keluhan::class, 'id_pengemudi', 'id_pengemudi');
    }
    public function getNamaPengemudiAttribute(): ?string
    {
        return $this->attributes['nma_user'] ?? null;
    }
    /*
     * Kompatibilitas sementara dengan view buatan teman yang masih memakai
     * $pengemudi->nma_user dan $pengemudi->email. Hapus kalau view sudah diganti.
     */

    public function getEmailAttribute(): ?string
    {
        return $this->user?->identifier;
    }
}