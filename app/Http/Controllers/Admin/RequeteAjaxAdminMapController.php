<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\AccordCooperation;
use App\Models\AccordCooperationPartenaireRelationship;
use App\Models\Partenaire;
use Illuminate\Http\Request;

class RequeteAjaxAdminMapController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware("auth");
    }

    function getPartenairesBeninois(Request $request){

        $all_partenaires_beninois = Partenaire::with("accordsCooperations")
        ->where("localisation_partenaire","national")
        ->whereIn("id",function($query){

            $query->select("partenaire_id")
            ->from("accord_cooperation_partenaire_relationships");
        })
        ->get();

        return response()->json(compact("all_partenaires_beninois"));
    }


    //Mettre à jour les données sur les partenaires à la cooperation
    function enregistrerPartenaireBeninoisDansTableIntermediaire(){

        $accords = AccordCooperation::all();

        foreach ($accords as $key => $accord) {
           
             //Enregistrement du partenae beninois
             $accord_partenaire = new AccordCooperationPartenaireRelationship();

             $check = AccordCooperationPartenaireRelationship::where("partenaire_id",$accord->partenaire_beninois_id)
             ->where("accord_cooperation_id",$accord->id)->first();

             if(!$check){

                 $partenaire_b = Partenaire::find($accord->partenaire_beninois_id);
                 $accord_partenaire->partenaire_id = $accord->partenaire_beninois_id;
                 $accord_partenaire->accord_cooperation_id = $accord->id;
                 $accord_partenaire->type_partenaire_accord = $partenaire_b->type_partenaire;
                 $accord_partenaire->date_signature = $accord->date_signature;
                 $accord_partenaire->save();
             }
        }

        return "OK";
    }

    //Mettre à jour les données sur les partenaires à la cooperation
    function modifierTypePartenaireDansTableAccordCooperationRelationship(){

        $accords = AccordCooperation::all();

        foreach ($accords as $key => $accord) {
           

             $all_partenaires_accords = AccordCooperationPartenaireRelationship::where("accord_cooperation_id",$accord->id)->get();

            foreach ($all_partenaires_accords??[] as $key => $relationship_partenaire) {

                if($relationship_partenaire->partenaire_id == $accord->partenaire_beninois_id){
   
                    $relationship_partenaire->type_partenaire_accord = "initiateur";
                    $relationship_partenaire->save();
                }
                else{
   
                   
                   $relationship_partenaire->type_partenaire_accord = "partenaire cooperant";
                   $relationship_partenaire->save();
                }
            }
        }

        return "OK";
    }
}
