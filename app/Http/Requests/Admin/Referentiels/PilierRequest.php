<?php

namespace App\Http\Requests\Admin\Referentiels;

use App\Models\Pilier;

class PilierRequest extends BaseReferentielRequest
{
    protected function table(): string
    {
        return 'piliers';
    }

    protected function colonne(): string
    {
        return 'intitule_pilier';
    }

    protected function modelClass(): string
    {
        return Pilier::class;
    }
}
