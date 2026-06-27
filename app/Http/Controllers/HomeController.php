<?php

namespace App\Http\Controllers;

use App\Models\Parfum;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Halaman utama: tampilkan parfum terbaru / featured
    public function index()
    {
        $parfums = Parfum::latest()->take(10)->get();

        return response()->json([
            'success' => true,
            'message' => 'Data beranda berhasil diambil',
            'data'    => $parfums
        ]);
    }
}
