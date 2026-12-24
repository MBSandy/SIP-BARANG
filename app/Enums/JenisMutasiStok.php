<?php

namespace App\Enums;

enum JenisMutasiStok: string
{
    case Masuk = 'Masuk';
    case Keluar = 'Keluar';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $jenis): string => $jenis->value, self::cases());
    }
}
