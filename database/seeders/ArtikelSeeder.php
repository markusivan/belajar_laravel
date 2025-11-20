<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;

class ArtikelSeeder extends Seeder
{
    public function run()
    {
        // Membuat 50 data dummy Artikel
        Artikel::factory()->count(50)->create();
    }
}
