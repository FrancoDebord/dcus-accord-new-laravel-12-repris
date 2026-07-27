<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Participants extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $table = 'participants';

    protected $fillable = ['nom_complet', 'civilite'];

    /**
     * Phase 3 §5 : remplace les deux pivots incohérents participant_activites
     * (projets) et act_hors_projet_parts (hors-projet), fusionnés en un seul
     * activite_participants avec discriminant activite_type.
     */
    public function activitesHorsProjet(): BelongsToMany
    {
        return $this->belongsToMany(ActiviteHorsProjet::class, 'activite_participants', 'participant_id', 'activite_id')
            ->using(ActiviteParticipant::class)
            ->wherePivot('activite_type', 'hors_projet')
            ->withTimestamps();
    }

    public function activitesProjet(): BelongsToMany
    {
        return $this->belongsToMany(ActiviteActionProjet::class, 'activite_participants', 'participant_id', 'activite_id')
            ->using(ActiviteParticipant::class)
            ->wherePivot('activite_type', 'projet')
            ->withTimestamps();
    }
}
