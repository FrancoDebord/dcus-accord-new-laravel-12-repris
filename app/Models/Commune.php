<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commune extends Model
{
    // use HasFactory;

    protected $table="communes";


    protected $guarded = [
        "created_at",
        "updated_at"
    ];

    public function departement(){

        return $this->belongsTo("App\Models\Departement","departement_id");
    }


    public function arrondissements(){

        return $this->hasMany("App\Models\Arrondissement","commune_id");
    }
}
