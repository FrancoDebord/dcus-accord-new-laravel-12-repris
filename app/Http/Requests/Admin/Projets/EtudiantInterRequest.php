<?php

namespace App\Http\Requests\Admin\Projets;

use App\Enums\TypeIndividuMobilite;

class EtudiantInterRequest extends BaseIndividuMobiliteRequest
{
    protected function type(): TypeIndividuMobilite
    {
        return TypeIndividuMobilite::Etudiant;
    }

    protected function routeParam(): string
    {
        return 'etudiant';
    }
}
