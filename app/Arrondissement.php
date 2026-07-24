<?php

namespace App;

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

        return $this->belongsTo("App\Commune","commune_id");
    }
    public function villages(){

        return $this->hasMany("App\Village","arrondissement_id");
    }
}
