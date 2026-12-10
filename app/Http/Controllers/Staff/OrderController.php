<?php

namespace App\Http\Controllers\Staff;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderCalculator;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    // Service buatan tim, di-inject lewat constructor
    public function __construct(
        private OrderCalculator $calculator,
        private StockService $stock,
    ) {
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $isRestrictedStaff = $user->isStaffMember();

        $status = $request->query('status');
        $payment = $request->query('bayar');
        $keyword = trim((string) $request->query('q', ''));

        // STRICT SECURITY: Staf dikunci mutlak pada transaksi miliknya HARI INI.
        // Parameter URL seperti ?dari=..., ?sampai=..., ?staff_id=... diabaikan total.
        $baseQuery = Order::query()
            ->when($isRestrictedStaff, function ($q) use ($user) {
                $q->where('staff_id', $user->id)
                    ->whereDate('created_at', now()->toDateString());
            });

        $orders = (clone $baseQuery)
            ->with(['staff'])
            ->withCount('items')
            ->when(array_key_exists((string) $status, Order::STATUSES), fn ($q) => $q->where('status', $status))
            ->when(array_key_exists((string) $payment, Order::PAYMENT_STATUSES), fn ($q) => $q->where('payment_status', $payment))
            ->when($keyword !== '', function ($q) use ($keyword) {
                $q->where(fn ($w) => $w->where('code', 'like', "%{$keyword}%")->orWhere('customer_name', 'like', "%{$keyword}%"));
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $counts = (clone $baseQuery)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $unpaid = (clone $baseQuery)
            ->where('payment_status', 'belum_bayar')
            ->where('status', '!=', 'dibatalkan')
            ->count();

        $myTodaySales = (int) (clone $baseQuery)
            ->where('status', '!=', 'dibatalkan')
            ->sum('total');

        $myTodayCompletedSales = (int) (clone $baseQuery)
            ->where('status', 'selesai')
            ->sum('total');

        return view('staff.orders.index', compact(
            'orders',
            'status',
            'payment',
            'keyword',
            'counts',
            'unpaid',
            'isRestrictedStaff',
            'myTodaySales',
            'myTodayCompletedSales'
        ));
    }

    public function create()
    {
        $products = Product::with('category')
            ->active()
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('staff.orders.create', compact('products'));
    }

    /** Simpan pesanan + rincian item. Semua atau tidak sama sekali (DB::transaction). */
    public function store(StoreOrderRequest $request)
    {
        $data = $request->validated();
        $selected = $request->selectedItems();
        $staff = $request->user();

        $order = DB::transaction(function () use ($selected, $data, $staff) {
            // Kunci produk + tolak kalau stok kurang
            $requested = $selected
                ->map(fn ($qty, $productId) => ['product_id' => (int) $productId, 'quantity' => $qty])
                ->values()
                ->all();

            $products = $this->stock->ensureAvailable($requested);

            // Harga diambil dari database, bukan dari input user
            $lines = collect($requested)->map(fn ($line) => [
                'product_id' => $line['product_id'],
                'product_name' => $products[$line['product_id']]->name,
                'price' => $products[$line['product_id']]->price,
                'cost_price' => $products[$line['product_id']]->cost_price ?? 0,
                'quantity' => $line['quantity'],
            ])->all();

            $totals = $this->calculator->calculate($lines);

            $order = Order::create([
                'code' => Order::generateCode(),
                'user_id' => null,
                'staff_id' => $staff->id,
                'customer_name' => $data['customer_name'],
                'phone' => ($data['phone'] ?? null) ?: '080000000000',
                'address' => ($data['address'] ?? null) ?: 'Transaksi Langsung di Outlet PIM (Petukangan Utara)',
                'status' => $data['status'],
                'payment_method' => $data['payment_method'],
                'payment_status' => $data['payment_status'],
                'total' => $totals['total'],
                'pickup_date' => now()->toDateString(),
                'notes' => $data['notes'] ?? null,
            ]);

            $order->items()->createMany($totals['items']);

            $this->stock->decrease($lines, $order, $staff->id);

            return $order;
        });

        return redirect()
            ->route('staff.orders.index')
            ->with('success', "Transaksi {$order->code} berhasil dicatat.");
    }

    public function show(Request $request, Order $order)
    {
        $this->authorizeStaffScope($request->user(), $order);

        $order->load(['items', 'user', 'staff']);

        return view('staff.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorizeStaffScope($request->user(), $order);

        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', OrderStatus::values())],
        ]);

        if (! in_array($data['status'], $order->nextStatuses(), true)) {
            return back()->with('error', 'Perubahan status tidak diizinkan dari "'.$order->statusLabel().'".');
        }

        if (! $order->staff_id) {
            $order->update(['staff_id' => $request->user()->id]);
        }

        try {
            $order->moveTo($data['status'], $request->user(), $request->input('cancel_reason'));
        } catch (ValidationException $e) {
            // Status sudah diubah orang lain di waktu yang sama
            return back()->with('error', $e->validator->errors()->first('status'));
        }

        return back()->with('success', 'Status pesanan diubah menjadi '.Order::STATUSES[$data['status']].'.');
    }

    public function updatePayment(Request $request, Order $order)
    {
        $this->authorizeStaffScope($request->user(), $order);

        $data = $request->validate([
            'payment_status' => ['required', 'in:belum_bayar,lunas'],
        ]);

        if ($order->status === 'dibatalkan') {
            return back()->with('error', 'Pesanan yang dibatalkan tidak bisa diubah status pembayarannya.');
        }

        if (! $order->staff_id) {
            $order->update(['staff_id' => $request->user()->id]);
        }

        $order->update($data);

        return back()->with('success', 'Status pembayaran: '.$order->paymentStatusLabel().'.');
    }

    public function exportPdf(Request $request)
    {
        $user = $request->user();
        $today = now();

        // Paksa override seluruh parameter URL — staf tidak bisa melebarkan jangkauan tanggal maupun user
        $orders = Order::with('items')
            ->where('staff_id', $user->id)
            ->whereDate('created_at', $today->toDateString())
            ->orderBy('created_at')
            ->get();

        $activeOrders = $orders->where('status', '!=', 'dibatalkan');
        $completedOrders = $orders->where('status', 'selesai');

        $summary = [
            'total_sales' => (int) $activeOrders->sum('total'),
            'completed_sales' => (int) $completedOrders->sum('total'),
            'total_transactions' => $orders->count(),
            'completed_transactions' => $completedOrders->count(),
        ];

        return view('staff.orders.pdf', compact('user', 'today', 'orders', 'summary'));
    }

    private function authorizeStaffScope(User $user, Order $order): void
    {
        if ($user->isOwner()) {
            return;
        }

        $isOwnerOfOrder = (int) $order->staff_id === (int) $user->id;
        $isToday = $order->created_at && $order->created_at->isToday();

        abort_unless($isOwnerOfOrder && $isToday, 403, 'Akses ditolak. Staf hanya dapat mengakses transaksi miliknya pada hari ini.');
    }
}
