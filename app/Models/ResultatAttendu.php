<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultatAttendu extends Model
{
    // use HasFactory;

    protected $table="resultat_attendus";

    public function projetConcerne(){

        return $this->belongsTo("App\Models\Projet","projet_id");
    }
}
