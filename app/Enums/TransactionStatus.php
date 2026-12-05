<?php

namespace App\Enums;

/**
 * State machine status transaksi: Baru -> Diproses -> Selesai, dan Batal.
 * Semua aturan "boleh pindah ke status apa" cuma ada di sini.
 */
enum TransactionStatus: string
{
    case Baru = 'baru';
    case Diproses = 'diproses';
    case Selesai = 'selesai';
    case Batal = 'batal';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    /** @return array<int, self> status tujuan yang valid dari status ini */
    public function nextStatuses(): array
    {
        return match ($this) {
            self::Baru => [self::Diproses, self::Batal],
            self::Diproses => [self::Selesai, self::Batal],
            self::Selesai, self::Batal => [], // status akhir
        };
    }

    public function canTransitionTo(self $target): bool
    {
        return in_array($target, $this->nextStatuses(), true);
    }
}
