<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasis'; // plural karenaaravel默认

    protected $fillable = [
        'user_id',
        'judul',
        'isi',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}