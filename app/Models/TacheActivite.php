<?php

namespace App\Models;

use App\Enums\EtatExecution;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TacheActivite extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $fillable = [
        'intitule', 'cout', 'source_financement', 'chronogramme', 'date_debut', 'date_fin',
        'structure_responsable', 'structure_associee', 'mode_passation', 'observation',
        'activite_relative_action_id', 'etat_execution', 'pourcentage_execution',
    ];

    protected $casts = [
        'etat_execution' => EtatExecution::class,
        'cout' => 'decimal:2',
        'pourcentage_execution' => 'decimal:2',
        'date_debut' => 'date',
        'date_fin' => 'date',
    ];

    public function activite(): BelongsTo
    {
        // structure_responsable / structure_associee sont des champs texte
        // libre dans le schéma réel (pas une FK vers organe_tutelles, contrairement
        // à ce que faisait l'ancien modèle - bug corrigé ici).
        return $this->belongsTo(ActiviteActionProjet::class, 'activite_relative_action_id');
    }
}
