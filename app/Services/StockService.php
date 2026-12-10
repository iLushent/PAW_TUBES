<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

/**
 * Semua perubahan stok lewat sini, dan setiap perubahan dicatat di stock_movements
 * (buku mutasi stok). Wajib dipanggil di dalam DB::transaction().
 */
class StockService
{
    /**
     * Kunci baris produk lalu pastikan semuanya aktif dan stoknya cukup.
     *
     * @param  array<int, array{product_id:int, quantity:int}>  $lines
     * @return Collection<int, Product> produk (terkunci) dengan key = id
     *
     * @throws ValidationException
     */
    public function ensureAvailable(array $lines, string $errorKey = 'items', string $hint = ''): Collection
    {
        $products = Product::whereIn('id', collect($lines)->pluck('product_id'))
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($lines as $line) {
            $product = $products[$line['product_id']] ?? null;

            if (! $product || ! $product->is_active || $product->stock < $line['quantity']) {
                $available = $product?->stock ?? 0;
                $name = $product?->name ?? 'Produk';

                throw ValidationException::withMessages([
                    $errorKey => "Stok {$name} tidak mencukupi (tersisa {$available} porsi).{$hint}",
                ]);
            }
        }

        return $products;
    }

    /**
     * Kurangi stok sesuai baris pesanan (type "out").
     *
     * @param  array<int, array{product_id:int, quantity:int}>  $lines
     */
    public function decrease(array $lines, Order $order, ?int $userId = null): void
    {
        foreach ($lines as $line) {
            $this->move(
                (int) $line['product_id'],
                -1 * (int) $line['quantity'],
                'out',
                $order,
                $userId,
                'Pesanan '.$order->code,
            );
        }
    }

    /**
     * Kembalikan stok dari item pesanan yang dibatalkan (type "in").
     * Item yang produknya sudah dihapus (product_id null) dilewati.
     *
     * @param  iterable<\App\Models\OrderItem>  $items
     */
    public function restore(iterable $items, Order $order, ?int $userId = null): void
    {
        foreach ($items as $item) {
            if (! $item->product_id) {
                continue;
            }

            $this->move(
                (int) $item->product_id,
                (int) $item->quantity,
                'in',
                $order,
                $userId,
                'Pembatalan pesanan '.$order->code,
            );
        }
    }

    private function move(int $productId, int $delta, string $type, Order $order, ?int $userId, string $note): void
    {
        $product = Product::lockForUpdate()->find($productId);

        if (! $product) {
            return;
        }

        $before = (int) $product->stock;
        $after = max(0, $before + $delta);

        $product->update(['stock' => $after]);

        StockMovement::create([
            'product_id' => $product->id,
            'user_id' => $userId,
            'order_id' => $order->id,
            'type' => $type,
            'quantity' => abs($delta),
            'stock_before' => $before,
            'stock_after' => $after,
            'note' => $note,
        ]);
    }
}
