<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang boleh diisi (WAJIB sesuai tabel users)
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'photo',
    ];

    /**
     * Kolom yang disembunyikan
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    /**
     * Get total denda from all peminjaman
     */
    public function getTotalDenda()
    {
        return $this->peminjaman()
            ->with('denda')
            ->get()
            ->sum(function($peminjaman) {
                return $peminjaman->denda ? $peminjaman->denda->denda : 0;
            });
    }
}


