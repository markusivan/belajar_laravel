<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegisterController extends Controller
{
    // Menampilkan halaman form registrasi
    public function create()
    {
        return view('register');
    }

    // Memproses data yang dikirim melalui form registrasi
    public function store(Request $request)
    {
        // Validasi data input: nama wajib dan email harus valid
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email',
        ]);

        // Menampilkan data setelah validasi berhasil
        return "Nama: " . $validatedData['name'] . ", Email: " . $validatedData['email'];
    }
}
