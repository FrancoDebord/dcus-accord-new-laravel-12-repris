<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class InfosBesoin extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $fillable = ['demandeur_partenaire_id', 'description_besoin'];

    /**
     * Remplace le pseudo-polymorphisme texte (type_demandeur "partenaire" vs
     * "structure_affiliee_structure") : les structures sont désormais des
     * `partenaires` comme les autres (Phase 3 §2), une FK directe suffit.
     */
    public function demandeur(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class, 'demandeur_partenaire_id');
    }

    public function besoins(): HasMany
    {
        return $this->hasMany(Besoin::class, 'infos_besoin_id');
    }

    public function partenairesConcernes(): BelongsToMany
    {
        return $this->belongsToMany(Partenaire::class, 'partenaires_besoins')->withTimestamps();
    }
}
