<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ActiviteHorsProjet extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $table = 'activites_hors_projets';

    protected $fillable = [
        'intitule_activite', 'accord_id', 'objectif_activite', 'date_activite', 'lieu_activite',
        'preside_par', 'communication', 'resultats', 'montant', 'budget_financement',
        'fichier_rapport', 'images',
    ];

    protected $casts = [
        'date_activite' => 'date',
        'montant' => 'decimal:2',
        'budget_financement' => 'decimal:2',
    ];

    public function president(): BelongsTo
    {
        return $this->belongsTo(Participants::class, 'preside_par');
    }

    public function accord(): BelongsTo
    {
        return $this->belongsTo(Accord::class, 'accord_id');
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(Participants::class, 'activite_participants', 'activite_id', 'participant_id')
            ->using(ActiviteParticipant::class)
            ->wherePivot('activite_type', 'hors_projet')
            ->withTimestamps();
    }
}
