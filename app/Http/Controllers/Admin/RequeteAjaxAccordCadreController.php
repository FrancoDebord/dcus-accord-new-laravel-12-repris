<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\AccordCadre;
use App\Models\AccordCooperation;
use App\Models\Partenaire;
use App\Models\Pays;
use Illuminate\Http\Request;

class RequeteAjaxAccordCadreController extends Controller
{
    

    function getListePartenairesMultilateralOrPays(Request $request){


        $type_partie =$request->type_partie;


        if($type_partie == "pays"){

            $list_institutions_ou_pays = Pays::orderBy("nom_pays","asc")->get();
        }
        else{

            // $list_institutions_ou_pays = Partenaire::where("categorie_partenaire","multi-latéral")
            // // ->orWhere("categorie_partenaire","bilatéral")
            // ->orderBy("intitule","asc")
            // ->get();

            $list_institutions_ou_pays = Partenaire::
            orderBy("nom_structure","asc")
            ->get();

        }

        return response()->json(
            compact("list_institutions_ou_pays")
        );


    }


    /**
     * Supprimer un accord cadre
     */


    function supprimerAccordCadre(Request $request){

        $id_accord = $request->id_accord;

        AccordCadre::destroy($id_accord);


        AccordCooperation::where("reference_accord_cadre", $id_accord)->update([
            "reference_accord_cadre"=>null
        ]);
        
        
        return response()->json([
            "message"=>"Suppression effectuée..."
        ]);


    }

}
