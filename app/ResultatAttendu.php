<?php

namespace App;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultatAttendu extends Model
{
    // use HasFactory;

    protected $table="resultat_attendus";

    public function projetConcerne(){

        return $this->belongsTo("App\Projet","projet_id");
    }
}
