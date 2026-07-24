<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SecteurActiviteProjet extends Model
{
    // use HasFactory;
    use SoftDeletes;

    protected $table="secteur_activite_projets";
    protected $guarded = ["created_at","updated_at"];


    public function listeProjetsAffilies(){

        return $this->hasMany("App\Models\Projet","secteur_activite_projet_id");
    }
}
