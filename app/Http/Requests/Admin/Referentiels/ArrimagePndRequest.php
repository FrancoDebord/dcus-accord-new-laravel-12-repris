<?php

namespace App\Http\Requests\Admin\Referentiels;

use App\Models\ArrimagePnd;

class ArrimagePndRequest extends BaseReferentielRequest
{
    protected function colonne(): string
    {
        return 'intitule_objectif';
    }

    protected function modelClass(): string
    {
        return ArrimagePnd::class;
    }
}
