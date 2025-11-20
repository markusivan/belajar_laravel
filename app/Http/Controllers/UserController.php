<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Membuat pengguna baru dan profil terkait
    public function createUserWithProfile()
    {
        // Membuat user baru
        $user = User::create([
            'name' => 'Bimo',
            'email' => 'bimo@example.com',
            'password' => bcrypt('password123'), // Password dienkripsi
        ]);

        // Membuat profil yang terkait dengan user tersebut
        $user->profile()->create([
            'bio' => 'Software Engineer',
            'phone' => '0987654321'
        ]);

        return response()->json([
            'message' => 'User and profile created successfully',
            'user' => $user,
            'profile' => $user->profile
        ]);
    }

    // Mengambil data user dengan profilnya
    public function showUserWithProfile($userId)
    {
        // Mencari pengguna berdasarkan ID dan memuat profilnya
        $user = User::with('profile')->find($userId);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json([
            'message' => 'User found with profile',
            'user' => $user,
            'profile' => $user->profile
        ]);
    }
}
