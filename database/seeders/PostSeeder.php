<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    public function run()
    {
        // Menghasilkan 50 post dummy menggunakan factory
        Post::factory()->count(50)->create();
    }
}
