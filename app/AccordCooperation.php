<?php

namespace App;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccordCooperation extends Model
{
    // use HasFactory;
    use SoftDeletes;


    protected $table="accord_cooperations";

    protected $guarded = [
        "created_at","updated_at","deleted_at"
    ];


    public function partenaire_beninois(){
        return $this->belongsTo("App\Partenaire","partenaire_beninois_id");
    }

    public function relationship_etablissement_partenaire_beninois(){

        return $this->belongsTo("App\StructureAffilieePartenaire","etablissement_partenaire_beninois");
    }

    

    public function etablissement_cible_accord_cooperation(){

        return $this->belongsToMany("App\Partenaire","etabl_cibles_accords", "accord_cooperation_id", "structure_affiliee_partenaire_id")
        ->withPivot([
            "appellation","partenaire_id"
        ])
        ->withTimestamps();
        // return $this->belongsToMany("App\StructureAffilieePartenaire","etabl_cibles_accords", "accord_cooperation_id", "structure_affiliee_partenaire_id")
        // ->withPivot([
        //     "appellation","partenaire_id"
        // ])
        // ->withTimestamps();
    }

    public function nature_accord(){
        return $this->belongsToMany("App\NatureAccord","pivot_accord_nature_accords", "accord_cooperation_id", "nature_accord_id")
        ->withTimestamps();
    }

    public function partenaires(){

        return $this->belongsToMany("App\Partenaire","accord_cooperation_partenaire_relationships","accord_cooperation_id","partenaire_id")
        ->withPivot([
            "date_signature","type_partenaire_accord"
        ])
        ->withTimestamps();
    }


    public function activitesHorsProjet(){

        return $this->hasMany("App\ActiviteHorsProjet","accord_cooperation_id");
    }


    public function etapesAccords(){

        return $this->belongsToMany("App\EtapeAccord","pivot_accord_etapes","accord_id","etape_accord_id")
        ->withPivot([
            "partenaire_id","date_etape_accord","info","active"
        ])
        ->withTimestamps();
    }


    public function listProjetsAccord(){

        return $this->hasMany("App\Projet","accord_cooperation_id");
    }


    public function accord_cadre(){

        // return $this->belongsTo("App\AccordCadre","reference_accord_cadre");
        return $this->belongsTo("App\AccordCooperation","reference_accord_cadre");
    }

}
