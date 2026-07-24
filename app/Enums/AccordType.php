<?php

namespace App\Enums;

enum AccordType: string
{
    case Cadre = 'cadre';
    case Cooperation = 'cooperation';

    public function label(): string
    {
        return match ($this) {
            self::Cadre => 'Accord-cadre',
            self::Cooperation => 'Accord de coopération',
        };
    }
}
