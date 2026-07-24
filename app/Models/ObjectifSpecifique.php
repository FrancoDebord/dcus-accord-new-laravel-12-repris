<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ObjectifSpecifique extends Model
{
    // use HasFactory;

    protected $table="objectif_specifiques";


    public function listeActionsObjectifSpecifique(){


        return $this->hasMany("App\Models\ActionProjet","objectif_specifique_id");
    }

    public function projetConcerne(){


        return $this->belongsTo("App\Models\Projet","projet_id");
    }

}
