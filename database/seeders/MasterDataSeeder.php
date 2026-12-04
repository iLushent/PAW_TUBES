<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\PaymentMethod;
use App\Models\Supplier;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // TODO: sesuaikan dengan sektor UMKM mitra setelah ERD final.
        foreach (['Makanan', 'Minuman', 'Lainnya'] as $name) {
            Category::create(['name' => $name]);
        }

        foreach ([['Pcs', 'pcs'], ['Kilogram', 'kg'], ['Porsi', 'porsi'], ['Gelas', 'gls']] as [$name, $abbr]) {
            Unit::create(['name' => $name, 'abbreviation' => $abbr]);
        }

        foreach (['Tunai', 'Transfer Bank', 'QRIS'] as $name) {
            PaymentMethod::create(['name' => $name]);
        }

        Supplier::create(['name' => 'Supplier Contoh A', 'contact_person' => 'Budi', 'phone' => '081200000001', 'address' => 'Jl. Contoh No. 1']);
        Supplier::create(['name' => 'Supplier Contoh B', 'contact_person' => 'Sari', 'phone' => '081200000002', 'address' => 'Jl. Contoh No. 2']);

        Customer::create(['name' => 'Pelanggan Umum']);
        Customer::create(['name' => 'Pelanggan Contoh', 'phone' => '081300000001', 'address' => 'Jl. Contoh No. 3']);
    }
}