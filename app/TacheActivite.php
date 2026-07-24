<?php

namespace App;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TacheActivite extends Model
{
    // use HasFactory;

    protected $table="tache_activites";

    protected $guarded=[
        "created_at","updated_at","deleted_at"
    ];

    public function activiteConcernee(){

        return $this->belongsTo("App\ActiviteActionProjet","activite_obj_spec_id");
    }


    public function structureAssociee(){

        return $this->belongsTo("App\OrganeTutelle","structure_associee");
    }

    public function structureResponsable(){

        return $this->belongsTo("App\OrganeTutelle","structure_responsable");
    }


}
