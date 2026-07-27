<?php

namespace App\Http\Requests\Admin\Referentiels;

use App\Models\ArrimageOdd;

class ArrimageOddRequest extends BaseReferentielRequest
{
    protected function colonne(): string
    {
        return 'intitule_objectif';
    }

    protected function modelClass(): string
    {
        return ArrimageOdd::class;
    }
}
