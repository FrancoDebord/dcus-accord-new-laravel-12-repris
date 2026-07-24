<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class EtudiantsInternationaux extends Model
{
    // use HasFactory;
    use SoftDeletes;

    protected $guarded = ['created_at','updated_at','deleted_at'];
    protected $table="etudiants_internationaux";

    public function paysetu(){

        return $this->belongsTo("App\Models\Pays","pays_id");
    }

    public function structureaffilieetu(){
        return $this->belongsTo("App\Models\StructureAffilieePartenaire","ecole_id");
    }

}
