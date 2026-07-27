<?php

namespace App\Http\Requests\Admin\Referentiels;

use App\Models\OrganeTutelle;

class OrganeTutelleRequest extends BaseReferentielRequest
{
    protected function colonne(): string
    {
        return 'intitule_organe';
    }

    protected function modelClass(): string
    {
        return OrganeTutelle::class;
    }
}
