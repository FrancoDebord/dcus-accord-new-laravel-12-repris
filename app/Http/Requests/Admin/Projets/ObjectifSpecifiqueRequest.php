<?php

namespace App\Http\Requests\Admin\Projets;

use App\Models\ObjectifSpecifique;
use App\Models\Projet;

class ObjectifSpecifiqueRequest extends BaseProjetItemRequest
{
    protected function modelClass(): string
    {
        return ObjectifSpecifique::class;
    }

    protected function routeParam(): string
    {
        return 'objectif_specifique';
    }

    protected function parentField(): string
    {
        return 'projet_id';
    }

    protected function parentModelClass(): string
    {
        return Projet::class;
    }
}
