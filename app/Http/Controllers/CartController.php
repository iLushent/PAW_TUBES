<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $lines = Cart::lines();
        $total = Cart::total($lines);

        return view('cart.index', compact('lines', 'total'));
    }

    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:500'],
        ]);

        if (! $product->is_active || $product->isSoldOut()) {
            return back()->with('error', $product->name.' sedang tidak tersedia.');
        }

        $wanted = Cart::quantityOf($product->id) + (int) ($data['quantity'] ?? 1);
        $final = min($wanted, $product->stock);

        Cart::set($product->id, $final);

        if ($final < $wanted) {
            return back()->with('error', "Stok {$product->name} hanya tersisa {$product->stock}. Jumlah di keranjang disesuaikan.");
        }

        return back()->with('success', "{$product->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:500'],
        ]);

        $final = min((int) $data['quantity'], $product->stock);
        Cart::set($product->id, $final);

        if ($final < (int) $data['quantity']) {
            return back()->with('error', "Stok {$product->name} hanya tersisa {$product->stock}.");
        }

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(Product $product)
    {
        Cart::remove($product->id);

        return back()->with('success', $product->name.' dihapus dari keranjang.');
    }
}
