<?php

namespace App\Http\Requests\Admin\Projets;

use App\Models\ActionProjet;
use App\Models\ObjectifSpecifique;

class ActionProjetRequest extends BaseProjetItemRequest
{
    protected function modelClass(): string
    {
        return ActionProjet::class;
    }

    protected function routeParam(): string
    {
        return 'action';
    }

    protected function parentField(): string
    {
        return 'objectif_specifique_id';
    }

    protected function parentModelClass(): string
    {
        return ObjectifSpecifique::class;
    }
}
