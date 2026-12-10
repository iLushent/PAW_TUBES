<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (Order::exists()) {
            return;
        }

        $owner = User::whereIn('role', [User::ROLE_OWNER, User::ROLE_ADMIN])->first();
        $staff = User::whereIn('role', [User::ROLE_STAFF, User::ROLE_KASIR])->first();
        $buyer = User::where('role', User::ROLE_PEMBELI)->first();
        $products = Product::all();

        $customers = [
            ['Gohan Dapot Asi', '081210000003', 'Jl. Pesanggrahan Raya No. 18, Jakarta Selatan', $buyer?->id, null],
            ['Bu Siti Rahma', '081311223344', 'SDN Petukangan Utara 05, Jakarta Selatan', null, $staff?->id],
            ['Pak Hendra Wijaya', '081522334455', 'Komplek Kodam Bintaro Blok C4, Jakarta Selatan', null, $staff?->id],
            ['Nadia Putri', '085733445566', 'Jl. Ciledug Raya No. 77, Petukangan Utara', null, $owner?->id],
            ['Rizky Pratama', '082144556677', 'Jl. Muchtar Raya No. 9, Pesanggrahan', null, null],
            ['Ibu Yanti', '081955667788', 'SMPN 245 Jakarta, Petukangan Utara', null, $staff?->id],
        ];

        $samples = [
            [-14, 'selesai', 'lunas', 'transfer', $customers[0], [[0, 4], [5, 6]]],
            [-12, 'selesai', 'lunas', 'tunai', $customers[1], [[4, 15], [6, 10]]],
            [-10, 'selesai', 'lunas', 'transfer', $customers[2], [[1, 3], [2, 2], [9, 2]]],
            [-8, 'selesai', 'lunas', 'tunai', $customers[3], [[0, 2], [7, 5]]],
            [-6, 'selesai', 'lunas', 'transfer', $customers[0], [[3, 2], [0, 3]]],
            [-5, 'selesai', 'lunas', 'tunai', $customers[4], [[4, 8], [8, 6]]],
            [-4, 'selesai', 'lunas', 'transfer', $customers[5], [[0, 10], [1, 5]]],
            [-3, 'selesai', 'lunas', 'tunai', $customers[1], [[2, 4], [5, 10]]],
            [-2, 'selesai', 'lunas', 'transfer', $customers[2], [[0, 6], [10, 3]]],
            [-1, 'selesai', 'lunas', 'tunai', $customers[3], [[1, 4], [6, 8]]],
            [0, 'selesai', 'lunas', 'tunai', $customers[1], [[0, 3], [6, 4]]],
            [0, 'diproses', 'lunas', 'transfer', $customers[0], [[0, 3], [1, 2]]],
            [0, 'pending', 'belum_bayar', 'tunai', $customers[4], [[2, 2], [7, 4]]],
            [0, 'pending', 'belum_bayar', 'transfer', $customers[5], [[4, 10]]],
            [-7, 'dibatalkan', 'belum_bayar', 'tunai', $customers[4], [[3, 2]]],
        ];

        foreach ($samples as [$daysAgo, $status, $payStatus, $payMethod, [$name, $phone, $address, $userId, $staffId], $lines]) {
            $at = now()->addDays($daysAgo)->setTime(rand(9, 17), rand(0, 59));

            $order = Order::create([
                'code' => Order::generateCode($at),
                'user_id' => $userId,
                'staff_id' => $staffId,
                'customer_name' => $name,
                'phone' => $phone,
                'address' => $address,
                'status' => $status,
                'payment_method' => $payMethod,
                'payment_status' => $payStatus,
                'total' => 0,
                'pickup_date' => $at->copy()->addDay()->toDateString(),
                'notes' => $daysAgo === 0 && $status === 'pending' ? 'Sirup dipisah ya Bu.' : null,
                'created_at' => $at,
                'updated_at' => $at,
            ]);

            $total = 0;
            foreach ($lines as [$idx, $qty]) {
                $p = $products[$idx] ?? $products->first();
                if (! $p) {
                    continue;
                }
                $sub = $p->price * $qty;
                $order->items()->create([
                    'product_id' => $p->id,
                    'product_name' => $p->name,
                    'price' => $p->price,
                    'cost_price' => $p->cost_price ?? 0,
                    'quantity' => $qty,
                    'subtotal' => $sub,
                ]);
                $total += $sub;
            }

            $order->update(['total' => $total]);
        }
    }
}
