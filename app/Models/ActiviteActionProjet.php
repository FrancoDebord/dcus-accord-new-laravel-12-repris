<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ActiviteActionProjet extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $table = 'activite_relatives_actions';

    protected $fillable = ['intitule', 'action_obj_specifique_id'];

    public function action(): BelongsTo
    {
        return $this->belongsTo(ActionProjet::class, 'action_obj_specifique_id');
    }

    public function taches(): HasMany
    {
        return $this->hasMany(TacheActivite::class, 'activite_relative_action_id');
    }
}
