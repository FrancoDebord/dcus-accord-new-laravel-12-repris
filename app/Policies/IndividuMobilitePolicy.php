<?php

namespace App\Policies;

use App\Enums\TypeIndividuMobilite;
use App\Models\IndividuMobilite;
use App\Models\User;

/**
 * Un seul modèle IndividuMobilite (type etudiant/enseignant, Phase 3 §6) mais
 * deux objets RBAC distincts déjà attribués dans les données migrées
 * (etudiant_inter/enseignant_inter) - même technique que AccordPolicy.
 */
class IndividuMobilitePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, IndividuMobilite $individu): bool
    {
        return true;
    }

    public function create(User $user, TypeIndividuMobilite $type): bool
    {
        return $user->hasPermission($this->objectName($type), 'create');
    }

    public function update(User $user, IndividuMobilite $individu): bool
    {
        return $user->hasPermission($this->objectName($individu->type_individu), 'edit');
    }

    public function delete(User $user, IndividuMobilite $individu): bool
    {
        return $user->hasPermission($this->objectName($individu->type_individu), 'delete');
    }

    private function objectName(TypeIndividuMobilite $type): string
    {
        return match ($type) {
            TypeIndividuMobilite::Etudiant => 'etudiant_inter',
            TypeIndividuMobilite::Enseignant => 'enseignant_inter',
        };
    }
}
