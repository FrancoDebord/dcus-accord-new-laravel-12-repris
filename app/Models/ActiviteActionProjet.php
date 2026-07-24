<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActiviteActionProjet extends Model
{
    // use HasFactory;

    protected $table="activite_relatives_actions";

    public function actionConcernee(){

        return $this->belongsTo("App\Models\ActionProjet","actions_obj_specifique_id");
    }

    public function listeTachesAffiliees(){

        return $this->hasMany("App\Models\TacheActivite","activite_obj_spec_id");
    }
}
