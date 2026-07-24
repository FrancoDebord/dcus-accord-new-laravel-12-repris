<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EnseignantsInternationaux extends Model
{
    //

    use SoftDeletes;

    protected $table="enseignants_internationaux";

    protected $guarded = ["created_at","updated_at"];

    public function paysEnseignant(){

        return $this->belongsTo("App\Models\Pays","pays_id");
    }

    public function structureaffilieEnseignant(){
        return $this->belongsTo("App\Models\StructureAffilieePartenaire","ecole_id");
    }

}
