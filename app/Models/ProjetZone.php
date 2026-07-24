<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Phase 3 §4 : remplace l'ancienne colonne texte projets.zones_intervention
 * (chaîne encodée maison "Zou#departement@...") par un pivot normalisé.
 */
class ProjetZone extends Model
{
    use HasFactory;

    protected $connection = 'new';

    public $timestamps = false;

    protected $fillable = ['projet_id', 'zone_type', 'zone_id', 'intitule_zone'];

    public function projet(): BelongsTo
    {
        return $this->belongsTo(Projet::class, 'projet_id');
    }

    /**
     * Résout la zone géographique réelle selon zone_type
     * (Departement, Commune, Arrondissement ou Village).
     */
    public function zone(): ?Model
    {
        $class = match ($this->zone_type) {
            'departement' => Departement::class,
            'commune' => Commune::class,
            'arrondissement' => Arrondissement::class,
            'village' => Village::class,
            default => null,
        };

        return $class ? $class::find($this->zone_id) : null;
    }
}
