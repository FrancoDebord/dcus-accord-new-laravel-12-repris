<?php

namespace App\Policies;

use App\Models\ArrimageOdd;
use App\Models\ArrimagePnd;
use App\Models\ObjectifPlanStrategiqueStructure;
use App\Models\SecteurActiviteProjet;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Policy générique pour les référentiels simples, enregistrée pour plusieurs
 * modèles à la fois (AuthServiceProvider). L'objet de permission est dérivé
 * du nom de classe du modèle (ex: App\Models\Axe -> "axe"), à faire
 * correspondre aux permissions RBAC migrées (Étape 7).
 */
class ReferentielPolicy
{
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
        // La donnée RBAC existante utilise "edit" comme nom d'opération (pas
        // "update" au sens Laravel) - la méthode reste nommée update() pour
        // suivre la convention des Policies, mais vérifie la vraie valeur.
        return $user->hasPermission($this->objectName(get_class($model)), 'edit');
    }

    public function delete(User $user, Model $model): bool
    {
        return $user->hasPermission($this->objectName(get_class($model)), 'delete');
    }

    /**
     * La donnée RBAC (legacy ET migrée, vérifié sur les deux) utilise des
     * noms d'objet plus courts que le nom de classe pour ces 4 référentiels
     * (ex: "odd" et non "arrimage_odd"). Sans cette correspondance explicite,
     * create/edit/delete échouaient silencieusement pour tout le monde
     * puisqu'aucune permission ne portait le nom dérivé automatiquement.
     */
    private const OBJECT_NAMES = [
        ArrimageOdd::class => 'odd',
        ArrimagePnd::class => 'pnd',
        ObjectifPlanStrategiqueStructure::class => 'plan_strategique',
        SecteurActiviteProjet::class => 'secteur_activite',
    ];

    private function objectName(string $modelClass): string
    {
        return self::OBJECT_NAMES[$modelClass] ?? Str::snake(class_basename($modelClass));
    }
}
