<?php

namespace App\Enums;

enum AccordPartenaireRole: string
{
    case PartieBeninoise = 'partie_beninoise';
    case PartieEtrangere = 'partie_etrangere';
    case EtablissementCible = 'etablissement_cible';
    case AutreSignataire = 'autre_signataire';

    public function label(): string
    {
        return match ($this) {
            self::PartieBeninoise => 'Partie béninoise',
            self::PartieEtrangere => 'Partie étrangère',
            self::EtablissementCible => 'Établissement cible',
            self::AutreSignataire => 'Autre signataire',
        };
    }
}
