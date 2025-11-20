<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;

class UserRoleController extends Controller
{
    // Menambahkan pengguna baru dengan beberapa role
    public function createUserWithRoles()
    {
        // Membuat user baru
        $user = User::create([
            'name' => 'Johan',
            'email' => 'johan@example.com',
            'password' => bcrypt('password123')
        ]);

        // Mengaitkan role dengan user yang baru dibuat
        $user->roles()->attach([1, 2]); // Mengaitkan dengan role Admin (ID 1) dan Editor (ID 2)

        return response()->json([
            'message' => 'User created and roles attached successfully',
            'user' => $user,
            'roles' => $user->roles,
        ]);
    }

    // Mengambil role berdasarkan userId
    public function getUserRoles($userId)
    {
        $user = User::with('roles')->find($userId);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json([
            'user' => $user,
            'roles' => $user->roles,
        ]);
    }
}
