<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    // Tampilkan semua wishlist milik user yang login
    public function index()
    {
        $wishlists = Wishlist::with('parfum')
                            ->where('user_id', Auth::id())
                            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data wishlist berhasil diambil',
            'data'    => $wishlists
        ]);
    }

    // Tambah parfum ke wishlist
    public function store(Request $request)
    {
        $request->validate([
            'parfum_id' => 'required|exists:parfums,id'
        ]);

        $wishlist = Wishlist::create([
            'user_id'   => Auth::id(),
            'parfum_id' => $request->parfum_id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Parfum berhasil ditambahkan ke wishlist',
            'data'    => $wishlist
        ], 201);
    }

    // Hapus item dari wishlist
    public function destroy($id)
    {
        $wishlist = Wishlist::findOrFail($id);
        $wishlist->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil dihapus dari wishlist'
        ]);
    }
}
