<?php

namespace App\Models;

use App\Enums\AccordPartenaireRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Phase 3 §3 : remplace accord_cooperation_partenaire_relationships +
 * etabl_cibles_accords. Pour role=EtablissementCible, partenaire_id peut être
 * NULL (aucune structure précise visée - cf. `appellation`, ex:
 * "Tous les établissements").
 */
class AccordPartenaire extends Pivot
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    public $incrementing = true;

    protected $table = 'accord_partenaires';

    protected $fillable = ['accord_id', 'partenaire_id', 'role', 'appellation', 'date_signature'];

    protected $casts = [
        'role' => AccordPartenaireRole::class,
        'date_signature' => 'date',
    ];

    public function accord(): BelongsTo
    {
        return $this->belongsTo(Accord::class, 'accord_id');
    }

    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class, 'partenaire_id');
    }
}
