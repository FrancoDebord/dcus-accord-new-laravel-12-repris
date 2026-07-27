<?php

namespace App\Policies;

use App\Models\Partenaire;
use App\Models\User;

/**
 * Objet RBAC "partenaires" (cf. legacy Auth::user()->isAuthorized("partenaires", ...)).
 * En plus du RBAC, la gestion d'un partenaire précis suit la portée définie
 * par HasPartenaireScope : un utilisateur à portée globale, le créateur du
 * partenaire, ou un utilisateur ayant ce partenaire (ou son parent) dans ses
 * scopes explicites - reprend la logique legacy (user_creator/user_type/
 * id_universites_couvertes_array), désormais posée sur le schéma normalisé.
 */
class PartenairePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Partenaire $partenaire): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('partenaires', 'create');
    }

    public function update(User $user, Partenaire $partenaire): bool
    {
        return $user->hasPermission('partenaires', 'edit') && $user->peutGererPartenaire($partenaire);
    }

    public function delete(User $user, Partenaire $partenaire): bool
    {
        return $user->hasPermission('partenaires', 'delete') && $user->peutGererPartenaire($partenaire);
    }
}
