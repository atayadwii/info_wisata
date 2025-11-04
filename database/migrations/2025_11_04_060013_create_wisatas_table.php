<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/..._create_wisata_table.php

public function up(): void
{
    Schema::create('wisata', function (Blueprint $table) {
        // 1. Set ID sebagai String dan Primary Key
        $table->string('id')->primary(); 
        
        $table->string('nama');
        $table->string('kategori');
        $table->string('kota');
        $table->string('imageUrl');
        $table->text('deskripsi');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wisatas');
    }
};
