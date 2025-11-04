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
    Schema::create('user_favorites', function (Blueprint $table) {
        $table->id();
        
        // Relasi ke tabel 'users'
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        // Relasi ke tabel 'wisata'
        // Kita pakai 'string' untuk ID wisata
        $table->string('wisata_id');
        $table->foreign('wisata_id')->references('id')->on('wisata')->onDelete('cascade');

        // Pastikan user tidak bisa mem-favorit 1 tempat 2x
        $table->unique(['user_id', 'wisata_id']);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_favorites');
    }
};
