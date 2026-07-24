<?php

namespace App\Enums;

enum EtatExecution: string
{
    case EnCours = 'en_cours';
    case Termine = 'termine';
    case Abandonne = 'abandonne';

    public function label(): string
    {
        return match ($this) {
            self::EnCours => 'En cours',
            self::Termine => 'Terminé',
            self::Abandonne => 'Abandonné',
        };
    }
}
