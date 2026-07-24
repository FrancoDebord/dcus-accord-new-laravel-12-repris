<?php

namespace App\Models;

use App\Enums\TypeIndividuMobilite;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Phase 3 §6 : fusion de EtudiantsInternationaux + EnseignantsInternationaux
 * (schémas identiques à la colonne près). Table vide au moment de la bascule
 * (Étape 7) - aucune donnée de mobilité n'existait en production.
 */
class IndividuMobilite extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $table = 'individus_mobilite';

    protected $fillable = [
        'type_individu', 'nom', 'prenom', 'date_naissance', 'sexe', 'email', 'telephone',
        'lieu_naissance', 'partenaire_id', 'pays_id',
    ];

    protected $casts = [
        'type_individu' => TypeIndividuMobilite::class,
        'date_naissance' => 'date',
    ];

    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class, 'partenaire_id');
    }

    public function pays(): BelongsTo
    {
        return $this->belongsTo(Pays::class, 'pays_id');
    }
}
