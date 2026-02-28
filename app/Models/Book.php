<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory; // Supaya bisa pake factory untuk testing / seeding

    // Nama tabel
    protected $table = 'buku';

    // Kolom yang boleh diisi mass assignment
    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'isbn',
        'cover',
        'kategori_id',
        'sinopsis',
        'stok'
    ];

    // Relasi ke tabel kategori
    public function kategori()
    {
        // foreign key = kategori_id, local key = id
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id');
    }

    // Relasi ke tabel ulasan
    public function ulasan()
    {
        // foreign key = buku_id, local key = id
        return $this->hasMany(Ulasan::class, 'buku_id');
    }

    // Relasi ke tabel peminjaman
    public function peminjaman()
    {
        // foreign key = buku_id, local key = id
        return $this->hasMany(Peminjaman::class, 'buku_id', 'id');
    }
}