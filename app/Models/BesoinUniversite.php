<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BesoinUniversite extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $table = 'besoins_universites';

    protected $fillable = [
        'domaine_formation', 'domaine_recherche', 'domaine_ntic', 'universites_beninoises',
        'autres_universites_beninoises', 'universites_africaines', 'universites_americaines',
        'universites_europeennes', 'universites_japonaises', 'universites_chinoises',
        'autres_universites_asiatiques', 'institutions_non_universitaires',
        'avis_domaines_prioritaires_cooperation', 'actions_majeures_entreprendre', 'partenaire_id',
    ];

    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class, 'partenaire_id');
    }
}
