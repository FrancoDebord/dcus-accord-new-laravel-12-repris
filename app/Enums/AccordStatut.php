<?php

namespace App\Enums;

enum AccordStatut: string
{
    case Brouillon = 'brouillon';
    case Signe = 'signe';
    case EnCours = 'en_cours';
    case Cloture = 'cloture';
    case Suspendu = 'suspendu';

    public function label(): string
    {
        return match ($this) {
            self::Brouillon => 'Brouillon',
            self::Signe => 'Signé',
            self::EnCours => 'En cours',
            self::Cloture => 'Clôturé',
            self::Suspendu => 'Suspendu',
        };
    }
}
