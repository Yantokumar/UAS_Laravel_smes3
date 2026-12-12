<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = Cart::with('product')->get();
        $total = $items->sum(fn ($item) => ($item->product?->price ?? 0) * $item->quantity);

        return response()->json([
            'success' => true,
            'data' => $items,
            'total_price' => $total,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $qty = $validated['quantity'] ?? 1;
        $cart = Cart::where('product_id', $validated['product_id'])->first();

        if ($cart) {
            $cart->increment('quantity', $qty);
        } else {
            $cart = Cart::create([
                'product_id' => $validated['product_id'],
                'quantity' => $qty,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang',
            'data' => $cart->load('product'),
        ], 201);
    }

    public function update(Request $request, string $id)
    {
        $cart = Cart::find($id);

        if (!$cart) {
            return response()->json([
                'success' => false,
                'message' => 'Item keranjang tidak ditemukan',
            ], 404);
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Keranjang diperbarui',
            'data' => $cart->load('product'),
        ]);
    }

    public function destroy(string $id)
    {
        $cart = Cart::find($id);

        if (!$cart) {
            return response()->json([
                'success' => false,
                'message' => 'Item keranjang tidak ditemukan',
            ], 404);
        }

        $cart->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item dihapus dari keranjang',
        ]);
    }
}
