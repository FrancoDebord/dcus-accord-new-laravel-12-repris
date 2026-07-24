<?php

namespace App\Models;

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

        return $this->belongsTo("App\Models\ActiviteActionProjet","activite_obj_spec_id");
    }


    public function structureAssociee(){

        return $this->belongsTo("App\Models\OrganeTutelle","structure_associee");
    }

    public function structureResponsable(){

        return $this->belongsTo("App\Models\OrganeTutelle","structure_responsable");
    }


}
