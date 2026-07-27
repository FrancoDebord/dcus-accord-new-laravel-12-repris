<?php

namespace App\Models;

use App\Enums\CategorieInstitution;
use App\Enums\CategoriePartenariat;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Phase 3 §2 : table unifiée - absorbe l'ancien structure_affiliee_partenaires
 * (via partenaire_parent_id, auto-référence déjà réellement utilisée avant
 * la bascule) et porte la distinction EPES via categorie_institution.
 */
class Partenaire extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $fillable = [
        'partenaire_parent_id', 'intitule', 'slug', 'sigle', 'tel', 'email', 'bp', 'pays_id',
        'categorie_institution', 'categorie_partenariat', 'breve_presentation', 'logo',
        'latitude', 'longitude', 'agree', 'afficher', 'a_la_une', 'user_creator_id',
    ];

    protected $casts = [
        'categorie_institution' => CategorieInstitution::class,
        'categorie_partenariat' => CategoriePartenariat::class,
        'agree' => 'boolean',
        'afficher' => 'boolean',
        'a_la_une' => 'boolean',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    public function pays(): BelongsTo
    {
        return $this->belongsTo(Pays::class, 'pays_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class, 'partenaire_parent_id');
    }

    public function structuresAffiliees(): HasMany
    {
        return $this->hasMany(Partenaire::class, 'partenaire_parent_id');
    }

    public function accords(): BelongsToMany
    {
        return $this->belongsToMany(Accord::class, 'accord_partenaires')
            ->withPivot(['role', 'appellation', 'date_signature'])
            ->withTimestamps();
    }

    public function accordsPrincipaux(): HasMany
    {
        return $this->hasMany(Accord::class, 'partenaire_principal_id');
    }

    public function besoinsUniversite(): HasMany
    {
        return $this->hasMany(BesoinUniversite::class, 'partenaire_id');
    }

    public function isEpes(): bool
    {
        return $this->categorie_institution === CategorieInstitution::Epes;
    }
}
