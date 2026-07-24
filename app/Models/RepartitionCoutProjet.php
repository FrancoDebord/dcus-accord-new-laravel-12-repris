<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class RepartitionCoutProjet extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $table = 'repartition_couts';

    protected $fillable = ['rubrique', 'valeur', 'partenaire_id', 'projet_id'];

    protected $casts = ['valeur' => 'decimal:2'];

    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class, 'partenaire_id');
    }

    public function projet(): BelongsTo
    {
        return $this->belongsTo(Projet::class, 'projet_id');
    }
}
