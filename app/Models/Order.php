<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Services\StockService;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

#[Fillable([
    'code', 'user_id', 'staff_id', 'customer_name', 'phone', 'address', 'status',
    'payment_method', 'payment_status', 'total', 'pickup_date', 'notes',
    'cancelled_by', 'cancelled_at', 'cancel_reason',
])]
class Order extends Model
{
    public const STATUSES = [
        'pending' => 'Pending',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const PAYMENT_METHODS = [
        'tunai' => 'Tunai',
        'transfer' => 'Transfer',
    ];

    public const PAYMENT_STATUSES = [
        'belum_bayar' => 'Belum bayar',
        'lunas' => 'Lunas',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'integer',
            'pickup_date' => 'date',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public static function generateCode(?\DateTimeInterface $date = null): string
    {
        $date ??= now();

        do {
            $code = 'PIM-'.$date->format('ymd').'-'.strtoupper(Str::random(4));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function paymentMethodLabel(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }

    public function paymentStatusLabel(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status] ?? $this->payment_status;
    }

    /** @return array<int, string> nilai status tujuan yang valid (aturannya ada di OrderStatus) */
    public function nextStatuses(): array
    {
        $current = OrderStatus::tryFrom((string) $this->status);

        return $current
            ? array_map(fn (OrderStatus $s) => $s->value, $current->nextStatuses())
            : [];
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'lunas';
    }

    public function itemCount(): int
    {
        return (int) $this->items->sum('quantity');
    }

    public function totalCost(): int
    {
        return (int) $this->items->sum(fn ($i) => ($i->cost_price ?? 0) * $i->quantity);
    }

    public function totalProfit(): int
    {
        return max(0, $this->total - $this->totalCost());
    }

    public function whatsappUrl(): string
    {
        $digits = preg_replace('/\D/', '', $this->phone);

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return 'https://wa.me/'.$digits;
    }

    /** Batalkan pesanan (stok dikembalikan). Pesanan berstatus akhir diabaikan. */
    public function cancel(?User $by = null, ?string $reason = null): void
    {
        if (! in_array(OrderStatus::Dibatalkan->value, $this->nextStatuses(), true)) {
            return;
        }

        $this->moveTo(OrderStatus::Dibatalkan->value, $by, $reason);
    }

    /**
     * Pindah status sesuai aturan OrderStatus. Baris dikunci supaya dua orang yang
     * mengubah status bersamaan tidak bentrok. Dibatalkan = stok kembali + jejak pembatalan.
     *
     * @throws ValidationException bila perpindahan status tidak diizinkan
     */
    public function moveTo(string $status, ?User $by = null, ?string $reason = null): void
    {
        DB::transaction(function () use ($status, $by, $reason) {
            $locked = static::with('items')->lockForUpdate()->findOrFail($this->id);

            $current = OrderStatus::from($locked->status);
            $target = OrderStatus::from($status);

            if (! $current->canTransitionTo($target)) {
                throw ValidationException::withMessages([
                    'status' => "Status tidak bisa diubah dari {$current->label()} ke {$target->label()}.",
                ]);
            }

            $changes = ['status' => $target->value];

            if ($target === OrderStatus::Dibatalkan) {
                app(StockService::class)->restore($locked->items, $locked, $by?->id);

                $changes += [
                    'cancelled_by' => $by?->id,
                    'cancelled_at' => now(),
                    'cancel_reason' => $reason,
                ];
            }

            $locked->update($changes);
        });

        $this->refresh();
    }
}
