<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        Product::create(['name' => 'Product 1']);
        Product::create(['name' => 'Product 2']);

        Category::create(['name' => 'Category 1']);
        Category::create(['name' => 'Category 2']);
    }
}
