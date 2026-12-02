<?php

namespace App\Enums;

enum JenisMutasi: string
{
    case Masuk = 'masuk';
    case Keluar = 'keluar';

    public function label(): string
    {
        return match ($this) {
            self::Masuk => 'Dana masuk',
            self::Keluar => 'Penggunaan dana',
        };
    }
}
