<?php

namespace App\Models;

use App\Enums\AccordStatut;
use App\Enums\AccordType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Phase 3 §3 : fusion de l'ancien AccordCadre + AccordCooperation en un seul
 * modèle (discriminant `type`). accord_cadres était vide en production au
 * moment de la bascule (Étape 7) : toutes les lignes existantes sont de
 * type AccordType::Cooperation.
 */
class Accord extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $fillable = [
        'type', 'accord_parent_id', 'partenaire_principal_id', 'intitule', 'slug',
        'reference_accord', 'resume', 'description_complete', 'domaine', 'statut',
        'date_signature', 'date_premiere_signature', 'document_url', 'nb_vues',
        'nb_telechargements', 'duree_annee', 'created_by_user_id',
    ];

    protected $casts = [
        'type' => AccordType::class,
        'statut' => AccordStatut::class,
        'date_signature' => 'date',
        'date_premiere_signature' => 'date',
    ];

    public function partenairePrincipal(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class, 'partenaire_principal_id');
    }

    public function accordParent(): BelongsTo
    {
        return $this->belongsTo(Accord::class, 'accord_parent_id');
    }

    public function accordsEnfants(): HasMany
    {
        return $this->hasMany(Accord::class, 'accord_parent_id');
    }

    public function createur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function natures(): BelongsToMany
    {
        return $this->belongsToMany(NatureAccord::class, 'accord_natures')->withTimestamps();
    }

    public function partenaires(): BelongsToMany
    {
        // ->using() est nécessaire pour que le cast de AccordPartenaire::$casts
        // (role -> AccordPartenaireRole) s'applique réellement : sans lui,
        // Eloquent utilise un Pivot générique et $pivot->role reste une simple
        // chaîne, faisant planter tout ->label() appelé dessus dans les vues.
        return $this->belongsToMany(Partenaire::class, 'accord_partenaires')
            ->using(AccordPartenaire::class)
            ->withPivot(['role', 'appellation', 'date_signature'])
            ->withTimestamps();
    }

    public function etapes(): BelongsToMany
    {
        return $this->belongsToMany(EtapeAccord::class, 'accord_etapes')
            ->withPivot(['info', 'date_etape', 'active'])
            ->withTimestamps();
    }

    public function projets(): HasMany
    {
        return $this->hasMany(Projet::class, 'accord_id');
    }

    public function activitesHorsProjet(): HasMany
    {
        return $this->hasMany(ActiviteHorsProjet::class, 'accord_id');
    }
}
