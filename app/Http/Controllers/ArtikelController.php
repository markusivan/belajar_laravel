<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    public function index(Request $request)
    {
        // Cek input pencarian
        $search = $request->input('search');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $artikels = Artikel::query();

        // Filter berdasarkan pencarian judul atau penulis
        if ($search) {
            $artikels->where(function ($query) use ($search) {
                $query->where('judul', 'LIKE', "%{$search}%")
                      ->orWhere('penulis', 'LIKE', "%{$search}%");
            });
        }

        // Filter berdasarkan rentang tanggal
        if ($startDate && $endDate) {
            $artikels->whereBetween('tanggal_terbit', [$startDate, $endDate]);
        } elseif ($startDate) {
            $artikels->whereDate('tanggal_terbit', '>=', $startDate);
        } elseif ($endDate) {
            $artikels->whereDate('tanggal_terbit', '<=', $endDate);
        }

        // Paginate hasil pencarian
        $artikels = $artikels->paginate(10);

        // Kirim data ke view
        return view('artikels.index', compact('artikels'));
    }
}
