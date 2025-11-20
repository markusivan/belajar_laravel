<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class EncryptController extends Controller
{
    public function encrypt(Request $request)
    {
        $data = $request->input('data');
        $encryptedData = Crypt::encryptString($data);
        return redirect()->back()->with('encrypted', $encryptedData);
    }

    public function decrypt(Request $request)
    {
        try {
            $encrypted = $request->input('encrypted');
            $decryptedData = Crypt::decryptString($encrypted);
            return redirect()->back()->with('decrypted', $decryptedData);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Data tidak valid atau sudah rusak');
        }
    }
}
