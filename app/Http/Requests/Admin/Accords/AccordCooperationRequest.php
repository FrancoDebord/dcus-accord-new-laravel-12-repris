<?php

namespace App\Http\Requests\Admin\Accords;

use App\Enums\AccordType;

class AccordCooperationRequest extends BaseAccordRequest
{
    protected function type(): AccordType
    {
        return AccordType::Cooperation;
    }
}
