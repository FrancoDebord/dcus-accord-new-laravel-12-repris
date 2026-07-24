<?php

namespace App\Enums;

enum TypeIndividuMobilite: string
{
    case Etudiant = 'etudiant';
    case Enseignant = 'enseignant';

    public function label(): string
    {
        return match ($this) {
            self::Etudiant => 'Étudiant',
            self::Enseignant => 'Enseignant',
        };
    }
}
