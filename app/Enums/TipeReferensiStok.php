<?php

namespace App\Enums;

enum TipeReferensiStok: string
{
    case BarangDatang = 'barang_datang';
    case Distribusi = 'distribusi';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $tipe): string => $tipe->value, self::cases());
    }

    public function label(): string
    {
        return match ($this) {
            self::BarangDatang => 'Barang Datang',
            self::Distribusi => 'Distribusi',
        };
    }
}
