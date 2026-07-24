<?php

namespace App;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActiviteActionProjet extends Model
{
    // use HasFactory;

    protected $table="activite_relatives_actions";

    public function actionConcernee(){

        return $this->belongsTo("App\ActionProjet","actions_obj_specifique_id");
    }

    public function listeTachesAffiliees(){

        return $this->hasMany("App\TacheActivite","activite_obj_spec_id");
    }
}
