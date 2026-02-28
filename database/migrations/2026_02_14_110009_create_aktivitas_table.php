<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('aktivitas', function (Blueprint $table) {
    $table->id(); // ID aktivitas
    $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // siapa yang meminjam
    $table->foreignId('buku_id')->constrained('buku')->onDelete('cascade'); // buku yang dipinjam
    $table->string('aksi'); // contoh: 'meminjam', 'mengembalikan'
    $table->text('keterangan')->nullable(); // catatan tambahan
    $table->timestamps(); // created_at & updated_at
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aktivitas');
    }
};
