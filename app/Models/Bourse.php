<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bourse extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'new';

    protected $fillable = ['intitule_bourse', 'provenance', 'breve_description', 'description', 'date_heure_cloture'];

    protected $casts = ['date_heure_cloture' => 'datetime'];
}
