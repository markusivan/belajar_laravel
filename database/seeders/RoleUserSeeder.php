<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class RoleUserSeeder extends Seeder
{
    public function run()
    {
        // Pastikan user & role ada
        $user1 = User::find(7);
        $user2 = User::find(8);

        if (!$user1 || !$user2) {
            dd("User dengan ID 1 atau 2 belum ada. Jalankan UserSeeder dulu.");
        }

        // Pastikan role juga ada
        if (!Role::find(1) || !Role::find(2) || !Role::find(3)) {
            dd("Role belum ada. Jalankan RoleSeeder dulu.");
        }

        // Hubungkan role ke user tanpa membuat duplikat
        $user1->roles()->syncWithoutDetaching([1, 2]);  
        $user2->roles()->syncWithoutDetaching([2, 3]);
    }
}
