<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Book; // Pastikan model buku adalah 'Book'; jika berbeda (mis. 'Buku'), ganti di sini dan di relasi
use App\Models\User;

class Koleksi extends Model
{
    use HasFactory;

    protected $table = 'koleksi';

    protected $fillable = [
        'user_id',
        'buku_id',
    ];

    /*
    |--------------------------------------------------------------------------
    */
public function buku()
{
    return $this->belongsTo(Book::class, 'buku_id'); // Relasi ke model Book; pastikan nama model benar
}

/*
|--------------------------------------------------------------------------
*/
public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}
}