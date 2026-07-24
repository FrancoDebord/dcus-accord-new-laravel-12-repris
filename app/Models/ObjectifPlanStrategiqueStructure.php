<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ObjectifPlanStrategiqueStructure extends Model
{
    // use HasFactory;
    use SoftDeletes;

    protected $table="objectif_plan_strategique_structures";

    protected $guarded = ["created_at","updated_at"];
    
    public function listeProjetsAffilies(){

        return $this->hasMany("App\Models\Projet","objectif_plan_strategique_structure_id");
    }
}
