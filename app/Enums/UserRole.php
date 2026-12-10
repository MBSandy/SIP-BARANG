<?php

namespace App\Enums;

enum UserRole: string
{
    case BagianAset = 'Bagian Aset';
    case AdminBidang = 'Admin Bidang';
    case KepalaBagianAset = 'Kepala Bagian Aset';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $role): string => $role->value, self::cases());
    }
}
