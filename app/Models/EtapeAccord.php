<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EtapeAccord extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $fillable = ['intitule', 'type_information_additionnelle'];

    /**
     * Phase 3 §3 : le pivot ne porte plus de partenaire_id (une étape de suivi
     * concerne l'accord dans son ensemble, pas un partenaire en particulier).
     */
    public function accords(): BelongsToMany
    {
        return $this->belongsToMany(Accord::class, 'accord_etapes')
            ->withPivot(['info', 'date_etape', 'active'])
            ->withTimestamps();
    }
}
