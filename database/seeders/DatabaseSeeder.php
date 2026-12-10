<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'owner@pisangijo.test'],
            [
                'name' => 'Hj. Murni (Owner PIM)',
                'phone' => '081210000001',
                'address' => 'Jl. Hj. Musa No. 142, Petukangan Utara, Pesanggrahan, Jakarta Selatan',
                'password' => 'Owner1234',
                'role' => User::ROLE_OWNER,
            ],
        );

        User::firstOrCreate(
            ['email' => 'staf@pisangijo.test'],
            [
                'name' => 'Rina (Staf Outlet PIM)',
                'phone' => '081210000002',
                'address' => 'Jl. Hj. Musa No. 142, Petukangan Utara, Pesanggrahan, Jakarta Selatan',
                'password' => 'Staf1234',
                'role' => User::ROLE_STAFF,
            ],
        );

        User::firstOrCreate(
            ['email' => 'pembeli@pisangijo.test'],
            [
                'name' => 'Gohan Dapot Asi',
                'phone' => '081210000003',
                'address' => 'Petukangan Utara, Pesanggrahan, Jakarta Selatan',
                'password' => 'Pembeli1234',
                'role' => User::ROLE_PEMBELI,
            ],
        );

        $pisangIjo = Category::firstOrCreate(['name' => 'Es Pisang Ijo']);
        $esMambo = Category::firstOrCreate(['name' => 'Es Mambo']);
        $topping = Category::firstOrCreate(['name' => 'Topping & Tambahan']);

        $products = [
            [$pisangIjo, 'Es Pisang Ijo Original', 'Pisang raja matang dibalut adonan pandan wangi, disiram bubur sumsum lembut, sirup coco pandan khas Makassar, dan kental manis.', 12000, 6500, 40],
            [$pisangIjo, 'Es Pisang Ijo Spesial Keju', 'Porsi original dilengkapi parutan keju cheddar melimpah di atas vla sumsum yang gurih-manis.', 15000, 8000, 30],
            [$pisangIjo, 'Es Pisang Ijo Cokelat Kacang', 'Paduan sirup merah Makassar dengan taburan meses cokelat dan kacang sangrai renyah.', 15000, 8000, 25],
            [$pisangIjo, 'Es Pisang Ijo Durian', 'Vla sumsum dicampur daging durian asli yang harum, cocok untuk pencinta durian.', 18000, 10500, 15],
            [$pisangIjo, 'Es Pisang Ijo Paket Hemat Sekolah', 'Porsi pas untuk jajanan anak sekolah dengan harga ramah kantong.', 8000, 4500, 50],
            [$esMambo, 'Es Mambo Kacang Hijau', 'Es mambo rumahan dari sari kacang hijau dan santan asli, manis pas tanpa pemanis buatan.', 3000, 1500, 60],
            [$esMambo, 'Es Mambo Cokelat Susu', 'Es mambo rasa cokelat pekat dengan susu segar favorit anak-anak.', 3000, 1500, 55],
            [$esMambo, 'Es Mambo Mangga', 'Dibuat dari buah mangga harum manis matang, segar diminum siang hari.', 3500, 1800, 45],
            [$esMambo, 'Es Mambo Stroberi', 'Rasa stroberi segar dengan potongan buah kecil di dalamnya.', 3500, 1800, 8],
            [$topping, 'Extra Bubur Sumsum', 'Tambahan satu cup kecil vla bubur sumsum gurih.', 3000, 1200, 30],
            [$topping, 'Extra Sirup Coco Pandan', 'Tambahan sirup merah khas Makassar dalam cup terpisah.', 2000, 800, 35],
        ];

        foreach ($products as [$cat, $name, $desc, $price, $costPrice, $stock]) {
            Product::updateOrCreate(
                ['name' => $name],
                [
                    'category_id' => $cat->id,
                    'description' => $desc,
                    'price' => $price,
                    'cost_price' => $costPrice,
                    'stock' => $stock,
                    'is_active' => true,
                ],
            );
        }

        if ($this->command) {
            $this->call(DemoSeeder::class);
        }
    }
}
