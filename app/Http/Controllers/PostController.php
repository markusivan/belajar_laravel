<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function createUserWithPosts()
    {
        $user = User::create([
            'name' => 'Aji Hartanto',
            'email' => 'aji@example.com',
            'password' => bcrypt('password123'),
        ]);

        $user->posts()->create([
            'title' => 'First Post',
            'content' => 'This is the content of the first post.',
        ]);

        $user->posts()->create([
            'title' => 'Second Post',
            'content' => 'This is the content of the second post.',
        ]);

        return response()->json([
            'message' => 'User and posts created successfully',
            'user' => $user,
            'posts' => $user->posts,
        ]);
    }

    public function testOneToMany($userId)
    {
        $user = User::with('posts')->find($userId);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json([
            'message' => 'One to Many relationship is successful',
            'user' => $user,
            'posts' => $user->posts,
        ]);
    }
}
