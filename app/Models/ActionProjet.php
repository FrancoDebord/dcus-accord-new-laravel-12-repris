<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ActionProjet extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $table = 'actions_obj_specifiques';

    protected $fillable = ['intitule', 'objectif_specifique_id'];

    public function objectifSpecifique(): BelongsTo
    {
        return $this->belongsTo(ObjectifSpecifique::class, 'objectif_specifique_id');
    }

    public function activites(): HasMany
    {
        return $this->hasMany(ActiviteActionProjet::class, 'action_obj_specifique_id');
    }
}
