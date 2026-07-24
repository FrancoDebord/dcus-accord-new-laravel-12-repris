<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class NatureAccord extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $fillable = ['intitule_nature', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function accords(): BelongsToMany
    {
        return $this->belongsToMany(Accord::class, 'accord_natures')->withTimestamps();
    }
}
