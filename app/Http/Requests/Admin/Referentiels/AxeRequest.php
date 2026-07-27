<?php

namespace App\Http\Requests\Admin\Referentiels;

use App\Models\Axe;

class AxeRequest extends BaseReferentielRequest
{
    protected function colonne(): string
    {
        return 'intitule_axe';
    }

    protected function modelClass(): string
    {
        return Axe::class;
    }
}
