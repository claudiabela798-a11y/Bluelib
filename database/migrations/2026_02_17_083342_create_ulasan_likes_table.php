<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulasan_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ulasan_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->unique(['ulasan_id', 'user_id']); // Supaya user cuma bisa like sekali per ulasan
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan_likes');
    }
};