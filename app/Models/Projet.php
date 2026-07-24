<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Projet extends Model
{
    // use HasFactory;

    protected $table="projets";

    protected $guarded = [
        "created_at","updated_at","deleted_at"
    ];


    public function accordConcerne(){

        return $this->belongsTo("App\Models\AccordCooperation","accord_cooperation_id");
    }


    public function pilier(){

        return $this->belongsTo("App\Models\Pilier","pilier_id");
    }

    public function axe(){

        return $this->belongsTo("App\Models\Axe","axe_id");
    }


    public function secteurActiviteProjet(){

        return $this->belongsTo("App\Models\SecteurActiviteProjet","secteur_activite_projet_id");
    }


    public function organeTutelle(){

        return $this->belongsTo("App\Models\OrganeTutelle","organe_tutelle_id");
    }
    public function arrimageOdd(){

        return $this->belongsTo("App\Models\ArrimageOdd","arrimage_odd_id");
    }
    public function arrimagePnd(){

        return $this->belongsTo("App\Models\ArrimagePnd","arrimage_pnd_id");
    }

    public function objectifPlanStrategiqueStructure(){

        return $this->belongsTo("App\Models\ObjectifPlanStrategiqueStructure","objectif_plan_strategique_structure_id");
    }


    public function listeObjectifsSpecifiques(){

        return $this->hasMany("App\Models\ObjectifSpecifique","projet_id");
    }


    public function listeResultatsAttendus(){

        return $this->hasMany("App\Models\ResultatAttendu","projet_id");
    }

    public function zones_intervention(){

        return $this->hasMany("App\Models\ZoneInterventionProjet","projet_id");
    }
}
