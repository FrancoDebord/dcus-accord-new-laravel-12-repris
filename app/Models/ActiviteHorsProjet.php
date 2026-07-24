<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class ActiviteHorsProjet extends Model
{
    // use HasFactory;
    use SoftDeletes;
    protected $guarded = ['created_at','updated_at','deleted_at'];

    protected $table="activites_hors_projets";

    public function president_activite(){

        return $this->belongsTo("App\Models\Participants","preside_par");
    }

    // public function participants(){

    //     return $this->belongsToMany("App\Models\Participants","act_hors_projet_parts","participant_id","activites_hors_projet_id");
    // }

    public function accordsCooperation(){

        return $this->belongsTo("App\Models\AccordCooperation","accord_cooperation_id");
    }
    public function participantsactivitesHP(){

        return $this->belongsToMany("App\Models\Participants","act_hors_projet_parts","activites_hors_projet_id","participant_id");
    }
}
