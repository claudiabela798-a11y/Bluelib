<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',
        'buku_id',
        'jumlah_hari',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'kode_peminjaman'
    ];

    // 🔥 UBAH datetime jadi date (tanpa jam)
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function denda()
    {
        return $this->hasOne(Denda::class);
    }

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Buku
    public function buku()
    {
        return $this->belongsTo(Book::class);
    }
}