<?php

namespace App\Http\Requests\Admin\Referentiels;

use App\Models\ObjectifPlanStrategiqueStructure;

class ObjectifPlanStrategiqueRequest extends BaseReferentielRequest
{
    protected function table(): string
    {
        return 'objectif_plan_strategique_structures';
    }

    protected function colonne(): string
    {
        return 'intitule_objectif';
    }

    protected function modelClass(): string
    {
        return ObjectifPlanStrategiqueStructure::class;
    }
}
