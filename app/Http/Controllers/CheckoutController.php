<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderCalculator;
use App\Services\StockService;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    // Service buatan tim, di-inject lewat constructor
    public function __construct(
        private OrderCalculator $calculator,
        private StockService $stock,
    ) {
    }

    public function index()
    {
        $lines = Cart::lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong. Pilih menu dulu.');
        }

        $total = Cart::total($lines);

        return view('checkout.index', compact('lines', 'total'));
    }

    public function store(Request $request)
    {
        $lines = Cart::lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $data = $request->validate([
            'phone' => ['required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'address' => ['required', 'string', 'max:500'],
            'pickup_date' => ['required', 'date', 'after_or_equal:today'],
            'payment_method' => ['required', 'in:tunai,transfer'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'phone.regex' => 'Nomor telepon harus nomor Indonesia, contoh 081234567890.',
            'pickup_date.after_or_equal' => 'Tanggal ambil tidak boleh sebelum hari ini.',
        ]);

        $user = $request->user();

        $order = DB::transaction(function () use ($lines, $data, $user) {
            // Kunci produk + tolak kalau stok kurang
            $requested = $lines->map(fn ($line) => [
                'product_id' => $line->product->id,
                'quantity' => $line->quantity,
            ])->all();

            $products = $this->stock->ensureAvailable($requested, 'cart', ' Ubah jumlah di keranjang.');

            // Harga diambil dari database, bukan dari keranjang/session
            $calcLines = collect($requested)->map(fn ($line) => [
                'product_id' => $line['product_id'],
                'product_name' => $products[$line['product_id']]->name,
                'price' => $products[$line['product_id']]->price,
                'cost_price' => $products[$line['product_id']]->cost_price ?? 0,
                'quantity' => $line['quantity'],
            ])->all();

            $totals = $this->calculator->calculate($calcLines);

            $order = Order::create([
                'code' => Order::generateCode(),
                'user_id' => $user->id,
                'staff_id' => null,
                'customer_name' => $user->name,
                'phone' => $data['phone'],
                'address' => $data['address'],
                'status' => 'pending',
                'payment_method' => $data['payment_method'],
                'payment_status' => 'belum_bayar',
                'total' => $totals['total'],
                'pickup_date' => $data['pickup_date'],
                'notes' => $data['notes'] ?? null,
            ]);

            $order->items()->createMany($totals['items']);

            $this->stock->decrease($calcLines, $order, $user->id);

            return $order;
        });

        $user->update([
            'phone' => $user->phone ?: $data['phone'],
            'address' => $user->address ?: $data['address'],
        ]);

        Cart::clear();

        return redirect()->route('orders.show', $order)
            ->with('success', "Pesanan {$order->code} berhasil dibuat. Tim PIM akan segera memprosesnya.");
    }
}
