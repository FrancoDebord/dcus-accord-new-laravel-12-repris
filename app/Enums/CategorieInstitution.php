<?php

namespace App\Enums;

enum CategorieInstitution: string
{
    case UniversitePubliqueBeninoise = 'universite_publique_beninoise';
    case Epes = 'epes';
    case PartenaireEtranger = 'partenaire_etranger';
    case Autre = 'autre';

    public function label(): string
    {
        return match ($this) {
            self::UniversitePubliqueBeninoise => 'Université publique béninoise',
            self::Epes => 'Établissement privé d\'enseignement supérieur (EPES)',
            self::PartenaireEtranger => 'Partenaire étranger',
            self::Autre => 'Autre',
        };
    }
}
