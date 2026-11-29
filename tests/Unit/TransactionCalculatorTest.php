<?php

namespace Tests\Unit;

use App\Services\TransactionCalculator;
use InvalidArgumentException;
use Tests\TestCase;

class TransactionCalculatorTest extends TestCase
{
    private array $items = [
        ['price' => 15000, 'qty' => 2], // Es Pisang Ijo
        ['price' => 5000, 'qty' => 1],  // Es Mambo
    ];

    public function test_subtotal_dihitung_otomatis(): void
    {
        $calc = new TransactionCalculator(11);

        $this->assertSame(35000, $calc->subtotal($this->items));
    }

    public function test_diskon_persen_dan_pajak_dihitung_setelah_diskon(): void
    {
        $result = (new TransactionCalculator(11))->calculate($this->items, 10, 'percent');

        $this->assertSame(35000, $result['subtotal']);
        $this->assertSame(3500, $result['discount']);
        $this->assertSame(31500, $result['taxable']);
        $this->assertSame(3465, $result['tax']);
        $this->assertSame(34965, $result['total']);
    }

    public function test_diskon_nominal_tetap(): void
    {
        $result = (new TransactionCalculator(11))->calculate($this->items, 5000, 'fixed');

        $this->assertSame(5000, $result['discount']);
        $this->assertSame(3300, $result['tax']);
        $this->assertSame(33300, $result['total']);
    }

    public function test_diskon_tidak_melebihi_subtotal(): void
    {
        $result = (new TransactionCalculator(11))->calculate($this->items, 999999, 'fixed');

        $this->assertSame(35000, $result['discount']);
        $this->assertSame(0, $result['total']);
    }

    public function test_tanpa_diskon_dan_keranjang_kosong(): void
    {
        $calc = new TransactionCalculator(11);

        $this->assertSame(0, $calc->calculate([])['total']);
        $this->assertSame(38850, $calc->calculate($this->items)['total']);
    }

    public function test_qty_tidak_valid_ditolak(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new TransactionCalculator(11))->subtotal([['price' => 5000, 'qty' => 0]]);
    }

    public function test_diskon_persen_lebih_dari_100_ditolak(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new TransactionCalculator(11))->discount(10000, 150, 'percent');
    }
}
