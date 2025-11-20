<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\File;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    // Menampilkan form upload
    public function showUploadForm()
    {
        $files = File::all();
        return view('upload', compact('files'));
    }

    // Proses upload file
    public function uploadFile(Request $request)
    {
        // Validasi file
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Ambil instance file
        $image = $request->file('file');

        // Nama file asli
        $originalName = $image->getClientOriginalName();

        // Generate nama baru (ditangani oleh mutator model)
        $record = File::create([
            'gambar' => $originalName,
        ]);

        // Simpan file ke storage
        $image->storeAs('uploads', $record->getRawGambar(), 'public');

        return back()->with('success', 'Gambar berhasil di-upload!');
    }

    // Menghapus file
    public function delete($id)
    {
        $file = File::findOrFail($id);

        // Hapus file dari storage
        Storage::disk('public')->delete('uploads/' . $file->getRawGambar());

        // Hapus dari database
        $file->delete();

        return back()->with('success', 'Gambar berhasil dihapus!');
    }
}
