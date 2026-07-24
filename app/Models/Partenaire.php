<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Partenaire extends Model
{
    // use HasFactory;
    use SoftDeletes;

    protected $table="partenaires";

    protected $guarded = [
        "created_at","updated_at","deleted_at"
    ];

    public function pays(){
        return $this->belongsTo("App\Models\Pays","pays_id");
    }

    public function listStructuresAffiliees(){
        return $this->hasMany("App\Models\Partenaire","partenaire_parent");
        // return $this->hasMany("App\Models\StructureAffilieePartenaire","partenaire_id");
    }

    public function accordsCooperations(){

        return $this->belongsToMany("App\Models\AccordCooperation","accord_cooperation_partenaire_relationships","partenaire_id","accord_cooperation_id")
        ->withPivot([
            "date_signature","type_partenaire_accord"
        ])
        ->withTimestamps();;
    }

    public function accordsCooperationsAvecUnPartenaireSpecifique($partenaire_id){

        $this_partenaire_accords =  $this->belongsToMany("App\Models\AccordCooperation","accord_cooperation_partenaire_relationships","partenaire_id","accord_cooperation_id")
        ->withPivot([
            "date_signature","type_partenaire_accord"
        ])
        ->withTimestamps()
        ->get();

        $accords_specifiques_avec_partenaire_id = [];

        foreach ($this_partenaire_accords as $key => $accord) {

            
            $ids_partenaires_accord = AccordCooperationPartenaireRelationship::where("accord_cooperation_id",$accord->id)
            ->pluck("partenaire_id")->toArray();

            if(in_array($partenaire_id, $ids_partenaires_accord)){ //alors, partenaire_id fait partie des partenaires

                $accords_specifiques_avec_partenaire_id[] = $accord;

            }

        }


        return collect($accords_specifiques_avec_partenaire_id);
    }


    public function listBesoinUniversite(){

        return $this->hasMany("App\Models\BesoinUniversite","partenaire_id");
    }

    public function partenaireAffilie(){

        return $this->belongsTo("App\Models\Partenaire","partenaire_parent");
    }

    public function listPartenairesCooperation(){

        $differents_accords = $this->accordsCooperations;

       

        $list_partenaires_avec_ce_partenaire = [];


        foreach ($differents_accords as $key => $accord) {
            
            $list_partenaires_accords = $accord->partenaires;

           
            
            foreach ($list_partenaires_accords as $key => $partenaire) {
                
                if(!in_array($partenaire->id,$list_partenaires_avec_ce_partenaire) && $partenaire->id != $this->id){
                    
                    $list_partenaires_avec_ce_partenaire[] = $partenaire->id;
                }
            }

            // var_dump($list_partenaires_avec_ce_partenaire, $accord->intitule);

        }

        $partenaires_object = Partenaire::find($list_partenaires_avec_ce_partenaire);

        return $partenaires_object;
    }
}
