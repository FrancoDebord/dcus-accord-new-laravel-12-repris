<?php

namespace App\Http\Requests\Admin\Accords;

use App\Enums\AccordType;

class AccordCadreRequest extends BaseAccordRequest
{
    protected function type(): AccordType
    {
        return AccordType::Cadre;
    }
}
