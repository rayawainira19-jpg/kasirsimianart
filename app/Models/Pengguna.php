<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diubah_pada';

    protected $table = 'pengguna';

    protected $fillable = [
        'nama',
        'nama_pengguna',
        'kata_sandi',
        'peran',
        'aktif',
    ];

    protected $hidden = [
        'kata_sandi',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
            'kata_sandi' => 'hashed',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->kata_sandi;
    }

    /** Pemetaan label H7 tanpa mengubah nilai role lama pada database. */
    public function getLabelPeranAttribute(): string
    {
        return $this->peran === 'owner' ? 'Admin' : 'Staff';
    }

    public function isOwner(): bool
    {
        return $this->peran === 'owner';
    }

    public function isAdmin(): bool
    {
        return $this->peran === 'admin';
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_pengguna');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_pengguna');
    }

    public function promo(): HasMany
    {
        return $this->hasMany(Promo::class, 'id_pengguna');
    }

    public function pengeluaran(): HasMany
    {
        return $this->hasMany(Pengeluaran::class, 'id_pengguna');
    }
}
