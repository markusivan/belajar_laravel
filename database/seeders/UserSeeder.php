<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Menambahkan beberapa user ke tabel 'users'
        User::create([
            'name' => 'Ega',
            'email' => 'ega@example.com',
            'password' => Hash::make('password123'), // Password dienkripsi
        ]);

        User::create([
            'name' => 'Erik',
            'email' => 'erik@example.com',
            'password' => Hash::make('password123'), // Password dienkripsi
        ]);
    }
}
