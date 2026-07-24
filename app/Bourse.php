<?php

namespace App;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bourse extends Model
{
    // use HasFactory;

    protected $table="bourses";

    protected $guarded = [
        "created_at", "updated_at"
    ];



    public function setDateHeureClotureAttribute($value){

        $this->attributes['date_heure_cloture'] = implode("T", explode(" ",$value));
    }
}
