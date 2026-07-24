<?php

namespace App\Http\Requests\Admin\Referentiels;

use App\Models\NatureAccord;

class NatureAccordRequest extends BaseReferentielRequest
{
    protected function table(): string
    {
        return 'nature_accords';
    }

    protected function colonne(): string
    {
        return 'intitule_nature';
    }

    protected function modelClass(): string
    {
        return NatureAccord::class;
    }
}
