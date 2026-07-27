<?php

namespace App\Http\Requests\Admin\Projets;

use App\Models\ActionProjet;
use App\Models\ActiviteActionProjet;

class ActiviteActionProjetRequest extends BaseProjetItemRequest
{
    protected function modelClass(): string
    {
        return ActiviteActionProjet::class;
    }

    protected function routeParam(): string
    {
        return 'activite';
    }

    protected function parentField(): string
    {
        return 'action_obj_specifique_id';
    }

    protected function parentModelClass(): string
    {
        return ActionProjet::class;
    }
}
