<?php

namespace App\Enums;

/**
 * State machine status pesanan: Pending -> Diproses -> Selesai, dan Dibatalkan.
 * Semua aturan "boleh pindah ke status apa" cuma ada di sini.
 * Nilai (value) sama persis dengan isi kolom orders.status dan Order::STATUSES.
 */
enum OrderStatus: string
{
    case Pending = 'pending';
    case Diproses = 'diproses';
    case Selesai = 'selesai';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Diproses => 'Diproses',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    /** @return array<int, self> status tujuan yang valid dari status ini */
    public function nextStatuses(): array
    {
        return match ($this) {
            self::Pending => [self::Diproses, self::Dibatalkan],
            self::Diproses => [self::Selesai, self::Dibatalkan],
            self::Selesai, self::Dibatalkan => [], // status akhir
        };
    }

    public function canTransitionTo(self $target): bool
    {
        return in_array($target, $this->nextStatuses(), true);
    }

    /** @return array<int, string> daftar nilai status, untuk rule validasi */
    public static function values(): array
    {
        return array_map(fn (self $s) => $s->value, self::cases());
    }

    /** @return array<string, string> [value => label] */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
