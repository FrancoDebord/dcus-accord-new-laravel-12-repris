<?php

namespace App\Enums;

enum CategoriePartenariat: string
{
    case Bilateral = 'bilateral';
    case Multilateral = 'multilateral';

    public function label(): string
    {
        return match ($this) {
            self::Bilateral => 'Bilatéral',
            self::Multilateral => 'Multilatéral',
        };
    }
}
