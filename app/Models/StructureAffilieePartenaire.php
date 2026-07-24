<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StructureAffilieePartenaire extends Model
{
    // use HasFactory;
    use SoftDeletes;

    protected $table="structure_affiliee_partenaires";


    protected $guarded = [
        "created_at","updated_at","deleted_at"
    ];

    public function partenaireAffilie(){

        return $this->belongsTo("App\Models\Partenaire","partenaire_id");
    }
    public function accordsBeneficies(){

        return $this->belongsToMany("App\Models\AccordCooperation","etabl_cibles_accords", "structure_affiliee_partenaire_id","accord_cooperation_id")
        ->withPivot([
            "appellation","partenaire_id"
        ])
        ->withTimestamps();
    }
}
