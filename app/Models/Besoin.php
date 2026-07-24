<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Besoin extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $fillable = ['libelle_besoin', 'infos_besoin_id', 'type_besoin_id', 'description'];

    public function infosBesoin(): BelongsTo
    {
        return $this->belongsTo(InfosBesoin::class, 'infos_besoin_id');
    }

    public function typeBesoin(): BelongsTo
    {
        return $this->belongsTo(TypeBesoin::class, 'type_besoin_id');
    }
}
