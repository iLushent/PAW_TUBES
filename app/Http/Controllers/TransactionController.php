<?php

namespace App\Http\Controllers;

use App\Enums\TransactionStatus;
use App\Http\Requests\StoreTransactionRequest;
use App\Models\Customer;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\StockService;
use App\Services\TransactionCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransactionController extends Controller
{
    // Service Class buatan Pischa, di-inject lewat constructor
    public function __construct(
        private TransactionCalculator $calculator,
        private StockService $stock,
    ) {
    }

    // Riwayat daftar transaksi (Pemilik dan Staf sama-sama bisa lihat)
    public function index(Request $request): View
    {
        $transactions = Transaction::with(['user', 'customer'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('search'), fn ($q) => $q->where('code', 'like', '%' . $request->input('search') . '%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statuses = TransactionStatus::cases();

        return view('transactions.index', compact('transactions', 'statuses'));
    }

    // Form transaksi multi-item
    public function create(): View
    {
        return view('transactions.create', [
            'products' => Product::where('is_active', true)->where('stock', '>', 0)->orderBy('name')->get(),
            'customers' => Customer::orderBy('name')->get(),
            'paymentMethods' => PaymentMethod::orderBy('name')->get(),
        ]);
    }

    // Simpan transaksi utama + rincian item. Semua atau tidak sama sekali (DB::transaction)
    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $transaction = DB::transaction(function () use ($data) {
            $products = Product::whereIn('id', collect($data['items'])->pluck('product_id'))
                ->get()
                ->keyBy('id');

            // Harga diambil dari database, bukan dari input user
            $lines = collect($data['items'])->map(fn ($item) => [
                'product_id' => $item['product_id'],
                'quantity' => (int) $item['quantity'],
                'price' => $products[$item['product_id']]->selling_price,
            ])->all();

            $this->stock->ensureAvailable($lines); // tolak kalau stok kurang
            $totals = $this->calculator->calculate($lines);

            $transaction = Transaction::create([
                'code' => Transaction::generateCode(),
                'user_id' => Auth::id(),
                'customer_id' => $data['customer_id'] ?? null,
                'payment_method_id' => $data['payment_method_id'],
                'status' => TransactionStatus::Baru,
                'transaction_date' => now(),
                'subtotal' => $totals['subtotal'],
                'discount' => $totals['discount'],
                'tax' => $totals['tax'],
                'total' => $totals['total'],
                'paid_amount' => $data['paid_amount'] ?? 0,
                'notes' => $data['notes'] ?? null,
            ]);

            $transaction->items()->createMany($totals['items']);

            $this->stock->decrease($lines);

            return $transaction;
        });

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('success', 'Transaksi ' . $transaction->code . ' berhasil dibuat');
    }

    // Detail transaksi + rincian item
    public function show(Transaction $transaction): View
    {
        $transaction->load(['items.product', 'user', 'customer', 'paymentMethod']);

        return view('transactions.show', compact('transaction'));
    }

    // Ubah status: Baru -> Diproses -> Selesai, atau Batal
    public function updateStatus(Request $request, Transaction $transaction): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(TransactionStatus::class)],
            'cancel_reason' => ['required_if:status,batal', 'nullable', 'string', 'max:255'],
        ], [
            'status.required' => 'Status wajib dipilih',
            'status.enum' => 'Status tidak valid',
            'cancel_reason.required_if' => 'Alasan pembatalan wajib diisi',
        ]);

        $target = TransactionStatus::from($validated['status']);

        // Pembatalan cuma boleh Pemilik
        abort_if(
            $target === TransactionStatus::Batal && ! Auth::user()->isOwner(),
            403,
            'Hanya Pemilik yang boleh membatalkan transaksi'
        );

        DB::transaction(function () use ($transaction, $target, $validated) {
            // Ambil ulang + kunci, biar dua orang yang ubah status barengan nggak bentrok
            $locked = Transaction::with('items')->lockForUpdate()->findOrFail($transaction->id);

            if (! $locked->status->canTransitionTo($target)) {
                throw ValidationException::withMessages([
                    'status' => "Status tidak bisa diubah dari {$locked->status->label()} ke {$target->label()}",
                ]);
            }

            $changes = ['status' => $target];

            // Dibatalkan -> stok dikembalikan + catat siapa, kapan, dan kenapa
            if ($target === TransactionStatus::Batal) {
                $this->stock->restore($locked->items);

                $changes += [
                    'cancelled_by' => Auth::id(),
                    'cancelled_at' => now(),
                    'cancel_reason' => $validated['cancel_reason'],
                ];
            }

            $locked->update($changes);
        });

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('success', 'Status transaksi diubah menjadi ' . $target->label());
    }
}