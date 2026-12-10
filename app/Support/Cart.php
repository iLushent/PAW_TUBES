<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Keranjang belanja berbasis session: [product_id => quantity].
 */
class Cart
{
    private const KEY = 'cart';

    public static function raw(): array
    {
        return session(self::KEY, []);
    }

    public static function count(): int
    {
        return (int) array_sum(self::raw());
    }

    public static function quantityOf(int $productId): int
    {
        return (int) (self::raw()[$productId] ?? 0);
    }

    public static function set(int $productId, int $quantity): void
    {
        $cart = self::raw();

        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $quantity;
        }

        session([self::KEY => $cart]);
    }

    public static function remove(int $productId): void
    {
        self::set($productId, 0);
    }

    public static function clear(): void
    {
        session()->forget(self::KEY);
    }

    /**
     * Baris keranjang beserta data produk terkini.
     *
     * @return Collection<int, object{product: Product, quantity: int, subtotal: int, short: bool}>
     */
    public static function lines(): Collection
    {
        $raw = self::raw();

        if (empty($raw)) {
            return collect();
        }

        $products = Product::whereIn('id', array_keys($raw))->active()->get()->keyBy('id');

        return collect($raw)
            ->filter(fn ($qty, $id) => $products->has($id))
            ->map(fn ($qty, $id) => (object) [
                'product' => $products[$id],
                'quantity' => (int) $qty,
                'subtotal' => $products[$id]->price * (int) $qty,
                'short' => (int) $qty > $products[$id]->stock,
            ])
            ->values();
    }

    public static function total(?Collection $lines = null): int
    {
        return (int) ($lines ?? self::lines())->sum('subtotal');
    }
}
