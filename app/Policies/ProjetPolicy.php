<?php

namespace App\Policies;

use App\Models\Projet;
use App\Models\User;

/**
 * Un Projet n'a pas de portée propre : elle se déduit de son Accord
 * (partenaire principal + partenaires liés), même logique que pour
 * AccordPolicy/PartenairePolicy.
 */
class ProjetPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Projet $projet): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('projet', 'create');
    }

    public function update(User $user, Projet $projet): bool
    {
        return $user->hasPermission('projet', 'edit') && $this->peutGerer($user, $projet);
    }

    public function delete(User $user, Projet $projet): bool
    {
        return $user->hasPermission('projet', 'delete') && $this->peutGerer($user, $projet);
    }

    private function peutGerer(User $user, Projet $projet): bool
    {
        if ($user->scope_global || $projet->created_by_user_id === $user->id) {
            return true;
        }

        $accord = $projet->accord;

        if (! $accord) {
            return false;
        }

        $visibleIds = $user->visiblePartenaireIds();

        return $visibleIds->contains($accord->partenaire_principal_id)
            || $accord->partenaires()->whereIn('partenaires.id', $visibleIds)->exists();
    }
}
