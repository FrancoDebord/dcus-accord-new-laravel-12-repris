<?php

namespace App\Services;

use App\Enums\TypeIndividuMobilite;
use App\Models\IndividuMobilite;

class IndividuMobiliteService
{
    public function create(TypeIndividuMobilite $type, array $data): IndividuMobilite
    {
        $data['type_individu'] = $type;

        return IndividuMobilite::create($data);
    }

    public function update(IndividuMobilite $individu, array $data): IndividuMobilite
    {
        $individu->update($data);

        return $individu;
    }

    public function delete(IndividuMobilite $individu): bool
    {
        return (bool) $individu->delete();
    }
}
