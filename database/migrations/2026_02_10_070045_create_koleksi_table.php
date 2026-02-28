<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('koleksi', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('buku_id')
                  ->constrained('books') // pastikan nama tabel buku benar
                  ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['user_id', 'buku_id']); // cegah duplikat
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('koleksi');
    }
};
