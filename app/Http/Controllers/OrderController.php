<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Parfum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;



class OrderController extends Controller
{

    public function checkout(Request $request)
    {
        $request->validate([
            'payment_method' => 'required',
            'shipping_address' => 'required'
        ]);

        DB::beginTransaction();

        try {

            $cart = Cart::with('items')
                ->where('user_id', $request->user()->id)
                ->first();

            if (!$cart || $cart->items->count() == 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cart kosong'
                ], 400);
            }

            $total = 0;

            foreach ($cart->items as $item) {
                $total += ($item->price * $item->quantity);
            }

            foreach ($cart->items as $item) {

                $parfum = Parfum::find($item->parfum_id);

                if (!$parfum) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Produk tidak ditemukan'
                    ], 404);
                }

                if ($parfum->stok < $item->quantity) {
                    return response()->json([
                        'success' => false,
                        'message' => "Stok {$parfum->nama_parfum} tidak mencukupi"
                    ], 400);
                }
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'total_price' => $total,
                'payment_method' => $request->payment_method,
                'shipping_address' => $request->shipping_address,
                'status' => 'pending'
            ]);

            foreach ($cart->items as $item) {

                OrderItem::create([
                    'order_id' => $order->id,
                    'parfum_id' => $item->parfum_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'subtotal' => $item->price * $item->quantity
                ]);
            }

            CartItem::where('cart_id', $cart->id)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Checkout berhasil',
                'data' => $order
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Riwayat pesanan user
    public function index(Request $request)
    {
        $orders = Order::with('items.parfum')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    // Detail pesanan
    public function show($id)
    {
        $order = Order::with('items.parfum')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $order
        ]);
    }

    public function allOrders()
    {
        $orders = Order::with([
            'user',
            'items.parfum'
        ])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,shipped,completed,cancelled'
        ]);

        DB::beginTransaction();

        try {

            $order = Order::with('items.parfum')
                ->findOrFail($id);

            if (
                $order->status === 'cancelled' &&
                $request->status !== 'cancelled'
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan yang sudah dibatalkan tidak dapat diubah lagi'
                ], 400);
            }


            if (
                $request->status === 'shipped' &&
                in_array($order->status, ['pending', 'paid'])
            ) {

                foreach ($order->items as $item) {

                    $parfum = $item->parfum;

                    if (!$parfum) {
                        continue;
                    }

                    if ($parfum->stok < $item->quantity) {

                        DB::rollBack();

                        return response()->json([
                            'success' => false,
                            'message' => "Stok {$parfum->nama_parfum} tidak mencukupi"
                        ], 400);
                    }

                    $parfum->decrement('stok', $item->quantity);
                }
            }

            if (
                $request->status === 'cancelled' &&
                $order->status !== 'cancelled' &&
                in_array($order->status, ['paid', 'shipped', 'completed'])
            ) {

                foreach ($order->items as $item) {

                    $parfum = $item->parfum;

                    if (!$parfum) {
                        continue;
                    }

                    $parfum->increment('stok', $item->quantity);
                }
            }

            $order->update([
                'status' => $request->status
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diperbarui',
                'data' => $order
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Cancel pesanan
    public function cancel($id)
    {
        $order = Order::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order tidak ditemukan'
            ], 404);
        }

        if ($order->user_id != Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak'
            ], 403);
        }

        if ($order->status != 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan hanya bisa dibatalkan jika status masih pending'
            ], 400);
        }

        $order->update([
            'status' => 'cancelled'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibatalkan',
            'data' => $order
        ]);
    }
}
