<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$from, $to, $mode, $statusFilter, $staffId] = $this->filters($request);

        $filteredOrders = $this->baseOrdersQuery($from, $to, $statusFilter, $staffId)->with(['items', 'staff'])->latest()->get();
        $completedOrders = $filteredOrders->where('status', 'selesai')->values();

        $series = $this->series($completedOrders, $from, $to, $mode);

        $revenue = (int) $completedOrders->sum('total');
        $totalCost = (int) $completedOrders->sum(fn ($o) => $o->totalCost());
        $netProfit = max(0, $revenue - $totalCost);

        $summary = [
            'revenue' => $revenue,
            'cost' => $totalCost,
            'profit' => $netProfit,
            'orders' => $completedOrders->count(),
            'all_orders' => $filteredOrders->count(),
            'average' => $completedOrders->count() ? (int) round($revenue / $completedOrders->count()) : 0,
            'items' => (int) $completedOrders->sum(fn ($o) => $o->itemCount()),
        ];

        $statusCounts = Order::whereDate('created_at', '>=', $from->toDateString())
            ->whereDate('created_at', '<=', $to->toDateString())
            ->when($staffId, fn ($q) => $q->where('staff_id', $staffId))
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $byPayment = $completedOrders->groupBy('payment_method')->map(fn (Collection $g) => (int) $g->sum('total'));

        $topProducts = $this->itemsQuery($from, $to, $staffId)
            ->selectRaw('order_items.product_name as name, SUM(order_items.quantity) as qty, SUM(order_items.subtotal) as revenue, SUM(order_items.cost_price * order_items.quantity) as cost')
            ->groupBy('order_items.product_name')
            ->orderByDesc('qty')
            ->limit(8)
            ->get();

        $stockProducts = Product::with('category')->orderBy('stock')->get();
        $stockSummary = [
            'total_sku' => $stockProducts->count(),
            'total_units' => (int) $stockProducts->sum('stock'),
            'inventory_cost_value' => (int) $stockProducts->sum(fn ($p) => $p->stock * $p->cost_price),
            'inventory_retail_value' => (int) $stockProducts->sum(fn ($p) => $p->stock * $p->price),
            'low_stock_count' => $stockProducts->filter(fn ($p) => $p->isLowStock() || $p->isSoldOut())->count(),
        ];

        $staffList = User::whereIn('role', [User::ROLE_OWNER, User::ROLE_ADMIN, User::ROLE_STAFF, User::ROLE_KASIR])
            ->orderBy('name')
            ->get();

        return view('admin.reports.index', [
            'from' => $from,
            'to' => $to,
            'mode' => $mode,
            'statusFilter' => $statusFilter,
            'staffId' => $staffId,
            'staffList' => $staffList,
            'filteredOrders' => $filteredOrders,
            'series' => $series,
            'summary' => $summary,
            'statusCounts' => $statusCounts,
            'byPayment' => $byPayment,
            'topProducts' => $topProducts,
            'stockProducts' => $stockProducts,
            'stockSummary' => $stockSummary,
        ]);
    }

    public function export(Request $request)
    {
        [$from, $to, , $statusFilter, $staffId] = $this->filters($request);

        $orders = $this->baseOrdersQuery($from, $to, $statusFilter, $staffId)
            ->with(['items', 'staff'])
            ->orderBy('created_at')
            ->get();

        $filename = 'laporan-keuangan-pim-'.$from->format('Ymd').'-'.$to->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Kode Transaksi',
                'Tanggal & Waktu',
                'Pelanggan',
                'Input Oleh (Staf/Online)',
                'Detail Item',
                'Status Pesanan',
                'Status Bayar',
                'Metode Bayar',
                'Total Pendapatan (Rp)',
                'Total Modal HPP (Rp)',
                'Laba Bersih (Rp)',
            ]);

            foreach ($orders as $o) {
                $cost = $o->totalCost();
                $profit = $o->status === 'dibatalkan' ? 0 : $o->totalProfit();

                fputcsv($out, [
                    $o->code,
                    $o->created_at->format('Y-m-d H:i'),
                    $o->customer_name,
                    $o->staff?->name ?? 'Order Online Pelanggan',
                    $o->items->map(fn ($i) => $i->product_name.' x'.$i->quantity)->implode('; '),
                    $o->statusLabel(),
                    $o->paymentStatusLabel(),
                    $o->paymentMethodLabel(),
                    $o->total,
                    $cost,
                    $profit,
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportPdf(Request $request)
    {
        [$from, $to, , $statusFilter, $staffId] = $this->filters($request);

        $orders = $this->baseOrdersQuery($from, $to, $statusFilter, $staffId)
            ->with(['items', 'staff'])
            ->orderBy('created_at')
            ->get();

        $completed = $orders->where('status', 'selesai');
        $revenue = (int) $completed->sum('total');
        $cost = (int) $completed->sum(fn ($o) => $o->totalCost());

        $summary = [
            'revenue' => $revenue,
            'cost' => $cost,
            'profit' => max(0, $revenue - $cost),
            'completed_count' => $completed->count(),
            'total_count' => $orders->count(),
        ];

        $stockProducts = Product::with('category')->orderBy('name')->get();
        $selectedStaff = $staffId ? User::find($staffId) : null;

        return view('admin.reports.pdf', compact(
            'from',
            'to',
            'statusFilter',
            'selectedStaff',
            'orders',
            'summary',
            'stockProducts'
        ));
    }

    private function filters(Request $request): array
    {
        $mode = $request->query('mode') === 'bulanan' ? 'bulanan' : 'harian';
        $statusFilter = (string) $request->query('status', '');
        if (! array_key_exists($statusFilter, Order::STATUSES)) {
            $statusFilter = '';
        }

        $staffId = $request->filled('staff_id') ? (int) $request->query('staff_id') : null;

        try {
            $from = $request->filled('dari') ? Carbon::parse($request->query('dari'))->startOfDay() : now()->startOfMonth();
            $to = $request->filled('sampai') ? Carbon::parse($request->query('sampai'))->startOfDay() : now()->startOfDay();
        } catch (\Throwable) {
            $from = now()->startOfMonth();
            $to = now()->startOfDay();
        }

        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }

        return [$from, $to, $mode, $statusFilter, $staffId];
    }

    private function baseOrdersQuery(Carbon $from, Carbon $to, string $statusFilter = '', ?int $staffId = null)
    {
        return Order::whereDate('created_at', '>=', $from->toDateString())
            ->whereDate('created_at', '<=', $to->toDateString())
            ->when($statusFilter !== '', fn ($q) => $q->where('status', $statusFilter))
            ->when($staffId, fn ($q) => $q->where('staff_id', $staffId));
    }

    private function itemsQuery(Carbon $from, Carbon $to, ?int $staffId = null)
    {
        return OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'selesai')
            ->whereDate('orders.created_at', '>=', $from->toDateString())
            ->whereDate('orders.created_at', '<=', $to->toDateString())
            ->when($staffId, fn ($q) => $q->where('orders.staff_id', $staffId));
    }

    private function series(Collection $orders, Carbon $from, Carbon $to, string $mode): Collection
    {
        $format = $mode === 'bulanan' ? 'Y-m' : 'Y-m-d';
        $grouped = $orders->groupBy(fn ($o) => $o->created_at->format($format));

        $rows = collect();
        $cursor = $mode === 'bulanan' ? $from->copy()->startOfMonth() : $from->copy();
        $end = $mode === 'bulanan' ? $to->copy()->startOfMonth() : $to->copy();

        while ($cursor->lte($end)) {
            $key = $cursor->format($format);
            $group = $grouped->get($key, collect());

            $rows->push((object) [
                'key' => $key,
                'label' => $mode === 'bulanan' ? $cursor->translatedFormat('M Y') : $cursor->format('d'),
                'full' => $mode === 'bulanan' ? $cursor->translatedFormat('F Y') : $cursor->translatedFormat('l, d M Y'),
                'revenue' => (int) $group->sum('total'),
                'count' => $group->count(),
            ]);

            $mode === 'bulanan' ? $cursor->addMonthNoOverflow() : $cursor->addDay();
        }

        return $rows;
    }
}
