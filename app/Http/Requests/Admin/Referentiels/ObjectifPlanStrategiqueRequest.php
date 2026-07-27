<?php

namespace App\Http\Requests\Admin\Referentiels;

use App\Models\ObjectifPlanStrategiqueStructure;

class ObjectifPlanStrategiqueRequest extends BaseReferentielRequest
{
    protected function colonne(): string
    {
        return 'intitule_objectif';
    }

    protected function modelClass(): string
    {
        return ObjectifPlanStrategiqueStructure::class;
    }
}
