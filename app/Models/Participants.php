<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Participants extends Model
{
    // use HasFactory;
    use SoftDeletes;

    protected $guarded = ['created_at','updated_at','deleted_at'];

    protected $table="participants";

    // public function activitesHorsProjet(){

    //     return $this->belongsToMany("App\Models\ActiviteHorsProjet","act_hors_projet_parts","participant_id","activites_hors_projet_id");
    // }
    public function activitesparticipants(){

        return $this->belongsToMany("App\Models\ActiviteHorsProjet","act_hors_projet_parts","participant_id","activites_hors_projet_id");
    }
}
