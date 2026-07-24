<?php

namespace App;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActionProjet extends Model
{
    // use HasFactory;

    protected $table = "actions_obj_specifiques";

    public function objectifSpecifiqueConcerne(){


        return $this->belongsTo("App\ObjectifSpecifique","objectif_specifique_id");
    }

    public function listeActivites(){

        return $this->hasMany("App\ActiviteActionProjet","actions_obj_specifique_id");
    }
}
