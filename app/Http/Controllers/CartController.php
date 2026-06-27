<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Parfum;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Lihat Cart
    public function index(Request $request)
    {
        $cart = Cart::with('items.parfum')
            ->where('user_id', $request->user()->id)
            ->first();

        return response()->json([
            'success' => true,
            'data' => $cart
        ]);
    }

    // Tambah ke Cart
    public function add(Request $request)
    {
        $request->validate([
            'parfum_id' => 'required|exists:parfum,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $parfum = Parfum::findOrFail($request->parfum_id);

        $cart = Cart::firstOrCreate([
            'user_id' => $request->user()->id
        ]);

        $item = CartItem::where('cart_id', $cart->id)
            ->where('parfum_id', $parfum->id)
            ->first();

        if ($item) {

            $item->update([
                'quantity' => $item->quantity + $request->quantity
            ]);

        } else {

            CartItem::create([
                'cart_id'   => $cart->id,
                'parfum_id' => $parfum->id,
                'quantity'  => $request->quantity,
                'price'     => $parfum->price
            ]);

        }

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang'
        ]);
    }

    // Update Quantity
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $item = CartItem::whereHas('cart', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })->findOrFail($id);

        $item->update([
            'quantity' => $request->quantity
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Quantity berhasil diperbarui'
        ]);
    }

    // Hapus Item Cart
    public function remove(Request $request, $id)
    {
        $item = CartItem::whereHas('cart', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })->findOrFail($id);

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil dihapus'
        ]);
    }

    // Total Harga
    public function total(Request $request)
    {
        $cart = Cart::where(
            'user_id',
            $request->user()->id
        )->first();

        if (!$cart) {
            return response()->json([
                'success' => true,
                'total' => 0
            ]);
        }

        $total = CartItem::where('cart_id', $cart->id)
            ->get()
            ->sum(function ($item) {
                return $item->price * $item->quantity;
            });

        return response()->json([
            'success' => true,
            'total' => $total
        ]);
    }
}