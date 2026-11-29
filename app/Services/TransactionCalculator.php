<?php

namespace App\Services;

use InvalidArgumentException;

class TransactionCalculator
{
    public const DISCOUNT_PERCENT = 'percent';
    public const DISCOUNT_FIXED = 'fixed';

    private float $taxRate;

    public function __construct(?float $taxRate = null)
    {
        $this->taxRate = $taxRate ?? (float) config('transaction.tax_rate', 11);
    }

    //Hitung Subtotal Item
    public function subtotal(iterable $items): int
    {
        $subtotal = 0;

        foreach ($items as $item) {
            $price = (int) data_get($item, 'price', 0);
            $qty = (int) data_get($item, 'qty', 0);

            if ($price < 0) {
                throw new InvalidArgumentException('Harga produk tidak boleh negatif.');
            }
            if ($qty < 1) {
                throw new InvalidArgumentException('Jumlah produk minimal 1.');
            }

            $subtotal += $price * $qty;
        }

        return $subtotal;
    }

    //Hitung Nominal Diskon
    public function discount(int $subtotal, float $value = 0, string $type = self::DISCOUNT_PERCENT): int
    {
        if ($value <= 0 || $subtotal <= 0) {
            return 0;
        }

        $discount = match ($type) {
            self::DISCOUNT_PERCENT => $this->percentDiscount($subtotal, $value),
            self::DISCOUNT_FIXED => (int) round($value),
            default => throw new InvalidArgumentException("Tipe diskon tidak dikenal: {$type}"),
        };

        return min($discount, $subtotal);
    }

    //Hitung Pajak
    public function tax(int $taxableAmount): int
    {
        return (int) round(max(0, $taxableAmount) * $this->taxRate / 100);
    }

    //Hitung Total Akhir: (subtotal - diskon) + pajak.
    public function total(int $subtotal, int $discount, int $tax): int
    {
        return max(0, $subtotal - $discount) + $tax;
    }

    //Hitung untuk Cart/Checkout.
    public function calculate(iterable $items, float $discountValue = 0, string $discountType = self::DISCOUNT_PERCENT): array
    {
        $subtotal = $this->subtotal($items);
        $discount = $this->discount($subtotal, $discountValue, $discountType);
        $taxable = $subtotal - $discount;
        $tax = $this->tax($taxable);

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'taxable' => $taxable,
            'tax_rate' => $this->taxRate,
            'tax' => $tax,
            'total' => $this->total($subtotal, $discount, $tax),
        ];
    }

    private function percentDiscount(int $subtotal, float $percent): int
    {
        if ($percent > 100) {
            throw new InvalidArgumentException('Diskon persen tidak boleh lebih dari 100.');
        }

        return (int) round($subtotal * $percent / 100);
    }
}
