<?php

namespace App\Http\Requests\Admin\Referentiels;

use App\Models\SecteurActiviteProjet;

class SecteurActiviteRequest extends BaseReferentielRequest
{
    protected function table(): string
    {
        return 'secteur_activite_projets';
    }

    protected function colonne(): string
    {
        return 'intitule_secteur';
    }

    protected function modelClass(): string
    {
        return SecteurActiviteProjet::class;
    }
}
