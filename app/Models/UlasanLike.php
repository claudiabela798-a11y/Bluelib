<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UlasanLike extends Model
{
    use HasFactory;

    protected $fillable = ['ulasan_id', 'user_id'];

    public function ulasan()
    {
        return $this->belongsTo(Ulasan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}