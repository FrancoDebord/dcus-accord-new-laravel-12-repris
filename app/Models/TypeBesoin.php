<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeBesoin extends Model
{
    use HasFactory;

    protected $connection = 'new';

    protected $fillable = ['libelle_besoin'];
}
