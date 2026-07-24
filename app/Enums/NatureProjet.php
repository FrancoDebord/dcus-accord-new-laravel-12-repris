<?php

namespace App\Enums;

enum NatureProjet: string
{
    case Academique = 'academique';
    case Recherche = 'recherche';

    public function label(): string
    {
        return match ($this) {
            self::Academique => 'Académique',
            self::Recherche => 'Recherche',
        };
    }
}
