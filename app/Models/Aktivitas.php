<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aktivitas extends Model
{
    use HasFactory;

    protected $table = 'aktivitas'; // nama tabel

    protected $fillable = [
        'user_id', 
        'buku_id', 
        'aksi', 
        'keterangan'
    ];

    // Relasi ke User
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Buku
    public function buku() {
        return $this->belongsTo(Book::class, 'buku_id');
    }
}