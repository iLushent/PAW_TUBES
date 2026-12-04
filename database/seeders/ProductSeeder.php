<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /** Produk contoh sementara. 20+ produk final dibuat bersama TransactionSeeder. */
    public function run(): void
    {
        $makanan = Category::where('name', 'Makanan')->value('id');
        $minuman = Category::where('name', 'Minuman')->value('id');
        $porsi = Unit::where('name', 'Porsi')->value('id');
        $gelas = Unit::where('name', 'Gelas')->value('id');
        $supplier = Supplier::value('id');

        $rows = [
            ['PRD-001', 'Produk Makanan 1', $makanan, $porsi, 10000, 15000, 50],
            ['PRD-002', 'Produk Makanan 2', $makanan, $porsi, 12000, 18000, 40],
            ['PRD-003', 'Produk Minuman 1', $minuman, $gelas, 3000, 6000, 80],
            ['PRD-004', 'Produk Minuman 2', $minuman, $gelas, 4000, 8000, 3], // stok menipis (demo alert)
        ];

        foreach ($rows as [$code, $name, $cat, $unit, $cost, $price, $stock]) {
            Product::create([
                'code' => $code, 'name' => $name,
                'category_id' => $cat, 'unit_id' => $unit, 'supplier_id' => $supplier,
                'cost_price' => $cost, 'selling_price' => $price, 'stock' => $stock,
            ]);
        }
    }
}