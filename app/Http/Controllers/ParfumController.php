<?php

namespace App\Http\Controllers;

use App\Models\Parfum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ParfumController extends Controller
{
    // Menampilkan semua parfum
    public function index()
    {
        $parfums = Parfum::all();

        return response()->json([
            'success' => true,
            'message' => 'Daftar parfum berhasil diambil',
            'data'    => $parfums
        ]);
    }

    public function bestSeller()
    {
        $table = (new Parfum)->getTable();

        $parfums = Parfum::select(
            'parfum.*',
            DB::raw('COALESCE(SUM(order_items.quantity),0) as total_sold')
        )
            ->leftJoin('order_items', 'parfum.id', '=', 'order_items.parfum_id')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'completed')
            ->groupBy('parfum.id')
            ->orderByDesc('total_sold')
            ->limit(4)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $parfums
        ]);
    }

    // Menampilkan detail parfum
    public function show($id)
    {
        $parfum = Parfum::find($id);

        if (!$parfum) {
            return response()->json([
                'success' => false,
                'message' => 'Parfum tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail parfum berhasil diambil',
            'data'    => $parfum
        ]);
    }

    // Search parfum berdasarkan nama
    public function search(Request $request)
    {
        $request->validate([
            'keyword' => 'required|string'
        ]);

        $keyword = $request->keyword;

        $parfums = Parfum::where('nama_parfum', 'like', "%{$keyword}%")
            ->orWhere('kategori', 'like', "%{$keyword}%")
            ->orWhere('deskripsi', 'like', "%{$keyword}%")
            ->orWhere('aroma_utama', 'like', "%{$keyword}%")
            ->orWhere('price', 'like', "%{$keyword}%")
            ->orWhere('volume', 'like', "%{$keyword}%")
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Hasil pencarian parfum',
            'data' => $parfums
        ]);
    }

    // Filter parfum berdasarkan kategori
    public function filter($kategori)
    {
        $parfums = Parfum::where('kategori', $kategori)->get();

        return response()->json([
            'success' => true,
            'message' => "Parfum dengan kategori '{$kategori}'",
            'data'    => $parfums
        ]);
    }

    // ADD PARFUM
    public function store(Request $request)
    {
        $request->validate([
            'nama_parfum' => 'required|string|max:255',
            'kategori'    => 'required|string|max:100',
            'price'       => 'required|numeric',
            'stok'        => 'required|integer',
            'volume'      => 'required|string|max:100',
            'aroma_utama' => 'required|string|max:255',
            'deskripsi'   => 'required|string',
            'gambar'      => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $gambar = $request->file('gambar')
            ->store('parfum', 'public');

        $parfum = Parfum::create([
            'nama_parfum' => $request->nama_parfum,
            'kategori'    => $request->kategori,
            'price'       => $request->price,
            'stok'        => $request->stok,
            'volume'      => $request->volume,
            'aroma_utama' => $request->aroma_utama,
            'deskripsi'   => $request->deskripsi,
            'gambar'      => $gambar
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Parfum berhasil ditambahkan',
            'data'    => $parfum
        ], 201);
    }

    // UPDATE PARFUM
    public function update(Request $request, $id)
    {
        $parfum = Parfum::find($id);

        if (!$parfum) {
            return response()->json([
                'success' => false,
                'message' => 'Parfum tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'nama_parfum' => 'required|string|max:255',
            'kategori'    => 'required|string|max:100',
            'price'       => 'required|numeric',
            'stok'        => 'required|integer',
            'volume'      => 'required|string|max:100',
            'aroma_utama' => 'required|string|max:255',
            'deskripsi'   => 'required|string'
        ]);

        $data = [
            'nama_parfum' => $request->nama_parfum,
            'kategori'    => $request->kategori,
            'price'       => $request->price,
            'stok'        => $request->stok,
            'volume'      => $request->volume,
            'aroma_utama' => $request->aroma_utama,
            'deskripsi'   => $request->deskripsi
        ];

        if ($request->hasFile('gambar')) {

            $gambar = $request->file('gambar')
                ->store('parfum', 'public');

            $data['gambar'] = $gambar;
        }

        $parfum->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Parfum berhasil diperbarui',
            'data'    => $parfum
        ]);
    }

    // DELETE PARFUM
    public function destroy($id)
    {
        $parfum = Parfum::find($id);

        if (!$parfum) {
            return response()->json([
                'success' => false,
                'message' => 'Parfum tidak ditemukan'
            ], 404);
        }

        $parfum->delete();

        return response()->json([
            'success' => true,
            'message' => 'Parfum berhasil dihapus'
        ]);
    }
}
