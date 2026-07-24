<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ArrimagePnd extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $fillable = ['intitule_objectif', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function projets(): HasMany
    {
        return $this->hasMany(Projet::class, 'arrimage_pnd_id');
    }
}
