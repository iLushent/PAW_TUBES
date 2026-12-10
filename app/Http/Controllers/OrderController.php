<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

/** Riwayat pesanan milik pembeli. */
class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $orders = $request->user()->orders()
            ->withCount('items')
            ->with('items')
            ->when(array_key_exists((string) $status, Order::STATUSES), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('orders.index', compact('orders', 'status'));
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load('items');

        return view('orders.show', compact('order'));
    }

    /** Pembeli hanya boleh membatalkan pesanan yang belum diproses. */
    public function cancel(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan yang sudah diproses tidak bisa dibatalkan. Hubungi kasir.');
        }

        $order->cancel($request->user(), 'Dibatalkan oleh pembeli');

        return back()->with('success', 'Pesanan dibatalkan.');
    }
}
