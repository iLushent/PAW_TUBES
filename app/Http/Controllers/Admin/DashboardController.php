<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $monthStart = now()->startOfMonth()->toDateString();

        $completedMonth = Order::with('items')
            ->where('status', 'selesai')
            ->whereDate('created_at', '>=', $monthStart)
            ->get();

        $revenueMonth = (int) $completedMonth->sum('total');
        $costMonth = (int) $completedMonth->sum(fn ($o) => $o->totalCost());

        $stats = [
            'revenue_today' => (int) Order::where('status', 'selesai')->whereDate('created_at', $today)->sum('total'),
            'orders_today' => Order::whereDate('created_at', $today)->count(),
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'diproses')->count(),
            'revenue_month' => $revenueMonth,
            'profit_month' => max(0, $revenueMonth - $costMonth),
            'customers' => User::where('role', User::ROLE_PEMBELI)->count(),
            'total_stock' => (int) Product::sum('stock'),
        ];

        $start = now()->subDays(6)->startOfDay();
        $perDay = Order::where('status', 'selesai')
            ->where('created_at', '>=', $start)
            ->get()
            ->groupBy(fn ($o) => $o->created_at->format('Y-m-d'));

        $series = collect(range(0, 6))->map(function ($i) use ($start, $perDay) {
            $d = $start->copy()->addDays($i);
            $group = $perDay->get($d->format('Y-m-d'), collect());

            return (object) [
                'key' => $d->format('Y-m-d'),
                'label' => $d->translatedFormat('D'),
                'full' => $d->translatedFormat('l, d M Y'),
                'revenue' => (int) $group->sum('total'),
                'count' => $group->count(),
            ];
        });

        $lowStock = Product::active()
            ->where('stock', '<=', Product::LOW_STOCK)
            ->orderBy('stock')
            ->limit(6)
            ->get();

        $recent = Order::with(['staff'])->withCount('items')->latest()->limit(6)->get();

        $top = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'selesai')
            ->where('orders.created_at', '>=', now()->subDays(29)->startOfDay())
            ->selectRaw('order_items.product_name as name, SUM(order_items.quantity) as qty')
            ->groupBy('order_items.product_name')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'series', 'lowStock', 'recent', 'top'));
    }
}
