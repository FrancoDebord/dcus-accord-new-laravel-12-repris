<?php

namespace App\Models;

use App\Enums\NatureProjet;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Projet extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $fillable = [
        'intitule_projet', 'reference_projet', 'nature_projet', 'accord_id', 'pilier_id', 'axe_id',
        'secteur_activite_projet_id', 'organe_tutelle_id', 'arrimage_odd_id', 'arrimage_pnd_id',
        'objectif_plan_strategique_structure_id', 'objectif_global', 'description_projet',
        'carte_potentiel_financement', 'cout_global', 'created_by_user_id',
    ];

    protected $casts = [
        'nature_projet' => NatureProjet::class,
        'cout_global' => 'decimal:2',
    ];

    public function accord(): BelongsTo
    {
        return $this->belongsTo(Accord::class, 'accord_id');
    }

    public function pilier(): BelongsTo
    {
        return $this->belongsTo(Pilier::class, 'pilier_id');
    }

    public function axe(): BelongsTo
    {
        return $this->belongsTo(Axe::class, 'axe_id');
    }

    public function secteurActiviteProjet(): BelongsTo
    {
        return $this->belongsTo(SecteurActiviteProjet::class, 'secteur_activite_projet_id');
    }

    public function organeTutelle(): BelongsTo
    {
        return $this->belongsTo(OrganeTutelle::class, 'organe_tutelle_id');
    }

    public function arrimageOdd(): BelongsTo
    {
        return $this->belongsTo(ArrimageOdd::class, 'arrimage_odd_id');
    }

    public function arrimagePnd(): BelongsTo
    {
        return $this->belongsTo(ArrimagePnd::class, 'arrimage_pnd_id');
    }

    public function objectifPlanStrategiqueStructure(): BelongsTo
    {
        return $this->belongsTo(ObjectifPlanStrategiqueStructure::class, 'objectif_plan_strategique_structure_id');
    }

    public function createur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function objectifsSpecifiques(): HasMany
    {
        return $this->hasMany(ObjectifSpecifique::class, 'projet_id');
    }

    public function resultatsAttendus(): HasMany
    {
        return $this->hasMany(ResultatAttendu::class, 'projet_id');
    }

    public function repartitionCouts(): HasMany
    {
        return $this->hasMany(RepartitionCoutProjet::class, 'projet_id');
    }

    public function zones(): HasMany
    {
        return $this->hasMany(ProjetZone::class, 'projet_id');
    }

    public function beneficiaires(): BelongsToMany
    {
        return $this->belongsToMany(Partenaire::class, 'beneficiaires_projets')->withTimestamps();
    }
}
