<?php

namespace App\Models\Concerns;

use App\Models\Partenaire;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

/**
 * Remplace l'ancien mécanisme users.universite_id / structure_affiliee_id
 * (CSV explosé en PHP à chaque appel, cf. Phase 1 §5.8) par le pivot
 * user_partenaire_scopes (Phase 3 §8). Un utilisateur avec scope_global voit
 * tout ; sinon il voit les partenaires explicitement assignés ainsi que leurs
 * structures affiliées (partenaire_parent_id).
 */
trait HasPartenaireScope
{
    public function partenaireScopes(): BelongsToMany
    {
        return $this->belongsToMany(Partenaire::class, 'user_partenaire_scopes');
    }

    public function visiblePartenaireIds(): Collection
    {
        if ($this->scope_global) {
            return Partenaire::query()->pluck('id');
        }

        $scopedIds = $this->partenaireScopes()->pluck('partenaires.id');

        $childIds = Partenaire::whereIn('partenaire_parent_id', $scopedIds)->pluck('id');

        return $scopedIds->merge($childIds)->unique()->values();
    }

    public function visiblePartenaires(): Builder
    {
        if ($this->scope_global) {
            return Partenaire::query();
        }

        return Partenaire::whereIn('id', $this->visiblePartenaireIds());
    }

    /**
     * Un utilisateur peut gérer un partenaire précis (au-delà du RBAC objet/
     * opération) s'il a la portée globale, s'il l'a créé, ou s'il lui est
     * explicitement assigné (lui ou son partenaire parent).
     */
    public function peutGererPartenaire(Partenaire $partenaire): bool
    {
        return $this->scope_global
            || $partenaire->user_creator_id === $this->id
            || $this->visiblePartenaireIds()->contains($partenaire->id);
    }
}
