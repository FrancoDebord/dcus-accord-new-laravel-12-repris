<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Village extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $fillable = ['nom_village', 'arrondissement_id'];

    public function arrondissement(): BelongsTo
    {
        // L'ancien modèle avait une faute de frappe ("arrondissemrnt_id") qui
        // cassait cette relation silencieusement - corrigée ici.
        return $this->belongsTo(Arrondissement::class, 'arrondissement_id');
    }
}
