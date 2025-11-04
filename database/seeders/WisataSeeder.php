<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Wisata;
use Illuminate\Support\Facades\DB;
// 1. Impor Schema
use Illuminate\Support\Facades\Schema;

class WisataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 2. Matikan cek keamanan
        Schema::disableForeignKeyConstraints();

        // 3. Kosongkan tabel (sekarang aman)
        DB::table('wisata')->truncate();

        // 4. Nyalakan lagi cek keamanan
        Schema::enableForeignKeyConstraints();

        // 5. Masukkan data (kode ini tetap sama)
        Wisata::create([
            'id' => 'w1',
            // ... (sisa data) ...
        ]);

        Wisata::create([
            'id' => 'w2',
            // ... (sisa data) ...
        ]);

        Wisata::create([
            'id' => 'w3',
            // ... (sisa data) ...
        ]);

        Wisata::create([
            'id' => 'w4',
            // ... (sisa data) ...
        ]);
    }
}