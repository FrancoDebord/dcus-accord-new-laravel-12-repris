<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pays extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $fillable = ['nom_pays', 'code_indicatif', 'continent', 'longitude', 'latitude', 'drapeau'];

    public function partenaires(): HasMany
    {
        return $this->hasMany(Partenaire::class, 'pays_id');
    }

    public function departements(): HasMany
    {
        return $this->hasMany(Departement::class, 'pays_id');
    }
}
