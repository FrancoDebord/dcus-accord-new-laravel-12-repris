<?php

namespace App\Policies;

use App\Models\ActionProjet;
use App\Models\ActiviteActionProjet;
use App\Models\Participants;
use App\Models\TacheActivite;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Policy générique pour les entités "enfant" du cluster Projets
 * (ObjectifSpecifique, ActionProjet, ActiviteActionProjet, TacheActivite,
 * Participants, ActiviteHorsProjet) : le legacy ne leur appliquait aucune
 * portée particulière au-delà du RBAC objet/opération (contrairement à
 * Partenaire/Accord/Projet), donc pas de vérification peutGerer() ici.
 *
 * Comme pour ReferentielPolicy, le nom d'objet RBAC réel diverge du nom de
 * classe pour plusieurs modèles - vérifié directement contre les contrôleurs
 * legacy avant d'écrire cette table de correspondance.
 */
class ProjetItemPolicy
{
    private const OBJECT_NAMES = [
        ActionProjet::class => 'actions',
        ActiviteActionProjet::class => 'activites',
        TacheActivite::class => 'tache',
        Participants::class => 'participant',
    ];

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Model $model): bool
    {
        return true;
    }

    public function create(User $user, string $modelClass): bool
    {
        return $user->hasPermission($this->objectName($modelClass), 'create');
    }

    public function update(User $user, Model $model): bool
    {
        return $user->hasPermission($this->objectName(get_class($model)), 'edit');
    }

    public function delete(User $user, Model $model): bool
    {
        return $user->hasPermission($this->objectName(get_class($model)), 'delete');
    }

    private function objectName(string $modelClass): string
    {
        return self::OBJECT_NAMES[$modelClass] ?? Str::snake(class_basename($modelClass));
    }
}
