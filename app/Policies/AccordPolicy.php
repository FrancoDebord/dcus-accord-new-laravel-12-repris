<?php

namespace App\Policies;

use App\Enums\AccordType;
use App\Models\Accord;
use App\Models\User;

/**
 * Un seul modèle Accord (type cadre/cooperation, Phase 3 §3) mais deux objets
 * RBAC distincts côté données migrées ("accord_cooperation"/"accord_cadre",
 * déjà attribués à des rôles réels) - le nom d'objet est donc dérivé du type,
 * pas de la classe (contrairement à ReferentielPolicy).
 */
class AccordPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Accord $accord): bool
    {
        return true;
    }

    public function create(User $user, AccordType $type): bool
    {
        return $user->hasPermission($this->objectName($type), 'create');
    }

    public function update(User $user, Accord $accord): bool
    {
        return $user->hasPermission($this->objectName($accord->type), 'edit') && $this->peutGerer($user, $accord);
    }

    public function delete(User $user, Accord $accord): bool
    {
        return $user->hasPermission($this->objectName($accord->type), 'delete') && $this->peutGerer($user, $accord);
    }

    private function peutGerer(User $user, Accord $accord): bool
    {
        if ($user->scope_global || $accord->created_by_user_id === $user->id) {
            return true;
        }

        $visibleIds = $user->visiblePartenaireIds();

        if ($visibleIds->contains($accord->partenaire_principal_id)) {
            return true;
        }

        return $accord->partenaires()->whereIn('partenaires.id', $visibleIds)->exists();
    }

    private function objectName(AccordType $type): string
    {
        return match ($type) {
            AccordType::Cadre => 'accord_cadre',
            AccordType::Cooperation => 'accord_cooperation',
        };
    }
}
