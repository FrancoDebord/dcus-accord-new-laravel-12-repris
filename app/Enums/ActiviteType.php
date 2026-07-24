<?php

namespace App\Enums;

enum ActiviteType: string
{
    case Projet = 'projet';
    case HorsProjet = 'hors_projet';

    public function label(): string
    {
        return match ($this) {
            self::Projet => 'Activité de projet',
            self::HorsProjet => 'Activité hors-projet',
        };
    }
}
