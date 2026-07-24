<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StructureAffilieePartenaire;
use App\Models\Partenaire;


class AjaxCreationCompteController extends Controller
{
    //

    public function __construct()
    {
        
    }

    function getListEtablissementByPartenaireId(Request $request){

        $id_partenaire_id_list_js = $request->id_partenaire_id_list_js;

    

        // $list_etablissements = null ;

        // if(empty($id_partenaire_id_list_js)){

        //     if(session()->has("list_partenaires_accord_ids_creation")){

        //         $list_ids_partenaires = session()->get("list_partenaires_accord_ids_creation");

        //         $list_etablissements = StructureAffilieePartenaire::whereIn("partenaire_id",$list_ids_partenaires)->get();

        //     }
        //     else
        //     {
        //         $list_etablissements = StructureAffilieePartenaire::all();
        //     }

        // }
        // else{

            $list_etablissements = Partenaire::whereIn("partenaire_parent",$id_partenaire_id_list_js)->get();

            // session()->put("list_partenaires_accord_ids_creation",$id_partenaire_id_list_js);
        // }

        return response()->json([
            "list_etablissements"=>$list_etablissements,
            "message"=>"ok"
        ]);
    }

}
