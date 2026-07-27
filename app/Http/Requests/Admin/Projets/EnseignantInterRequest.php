<?php

namespace App\Http\Requests\Admin\Projets;

use App\Enums\TypeIndividuMobilite;

class EnseignantInterRequest extends BaseIndividuMobiliteRequest
{
    protected function type(): TypeIndividuMobilite
    {
        return TypeIndividuMobilite::Enseignant;
    }

    protected function routeParam(): string
    {
        return 'enseignant';
    }
}
