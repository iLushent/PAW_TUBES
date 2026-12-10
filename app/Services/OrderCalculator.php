<?php

namespace App\Services;

/**
 * Perhitungan otomatis pesanan. Harga SELALU dari database (Product), bukan dari input user.
 *
 * Format baris masukan: product_id, product_name, price, cost_price, quantity
 */
class OrderCalculator
{
    /**
     * @param  array<int, array{product_id:int, product_name:string, price:int, cost_price:int, quantity:int}>  $lines
     * @return array{items: array<int, array<string, int|string>>, total: int}
     */
    public function calculate(array $lines): array
    {
        $items = [];
        $total = 0;

        foreach ($lines as $line) {
            $quantity = (int) $line['quantity'];
            $price = (int) $line['price'];
            $subtotal = $price * $quantity;

            $items[] = [
                'product_id' => $line['product_id'],
                'product_name' => $line['product_name'],
                'price' => $price,
                'cost_price' => (int) ($line['cost_price'] ?? 0),
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];

            $total += $subtotal;
        }

        return ['items' => $items, 'total' => $total];
    }
}
