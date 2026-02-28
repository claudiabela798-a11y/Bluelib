<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $table = 'ulasan';
    protected $fillable = ['buku_id', 'user_id', 'isi', 'rating'];

    public function user() {
    return $this->belongsTo(User::class);
}

public function buku() {
    return $this->belongsTo(Book::class);
}

public function likes()
{
    return $this->hasMany(UlasanLike::class);
}
}