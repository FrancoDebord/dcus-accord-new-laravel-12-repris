<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZoneInterventionProjet extends Model
{
    // use HasFactory;

    protected $table="zones_intervention_projets";
    protected $guarded=[
        "created_at","updated_at","deleted_at"
    ];

    function ProjetConcerne(){

        return $this->belongsTo("App\Models\Projet","projet_id");
    }

}
