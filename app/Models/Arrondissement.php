<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Arrondissement extends Model
{
    // use HasFactory;

    protected $table="arrondissements";

    protected $guarded = [
        "created_at",
        "updated_at"
    ];


    public function commune(){

        return $this->belongsTo("App\Models\Commune","commune_id");
    }
    public function villages(){

        return $this->hasMany("App\Models\Village","arrondissement_id");
    }
}
