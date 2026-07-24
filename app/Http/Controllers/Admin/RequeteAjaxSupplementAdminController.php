<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\AccordCooperation;
use App\Models\Partenaire;
use Illuminate\Http\Request;

class RequeteAjaxSupplementAdminController extends Controller
{
    //

    function __construct()
    {
        $this->middleware("auth");
    }

    function getAccordsEntreDeuxPartenaires(Request $request){


       try {
        $partenaire_principal_id = $request->partenaire_principal_id;
        $partenaire_secondaire_id = $request->partenaire_secondaire_id;

        $partenaire_1 =Partenaire::findOrFail($partenaire_principal_id);
        $partenaire_2 =Partenaire::findOrFail($partenaire_secondaire_id);


        $accords_ids = $partenaire_1->accordsCooperationsAvecUnPartenaireSpecifique($partenaire_secondaire_id);

        return response()->json([
            "code_erreur"=>0,
            "accords"=>$accords_ids,
            "partenaire_1"=>$partenaire_1,
            "partenaire_2"=>$partenaire_2,
            "path_to_doc"=>asset(""),
        ]);
       } catch (\Throwable $th) {
       
        return response()->json([
            "code_erreur"=>1,
            "message"=>"Une exception a été levée lors de la requête : ".$th->getMessage()
        ]);
       }

    }

    function getAccordsUnSeulPartenaire(Request $request){


        try {
         $partenaire_principal_id = $request->partenaire_principal_id;
 
         $partenaire_1 =Partenaire::findOrFail($partenaire_principal_id);
 
 
         $accords_ids = $partenaire_1->accordsCooperations;

 
         return response()->json([
             "code_erreur"=>0,
             "accords"=>$accords_ids,
             "partenaire_1"=>$partenaire_1,
             "path_to_doc"=>asset(""),
         ]);
        } catch (\Throwable $th) {
        
         return response()->json([
             "code_erreur"=>1,
             "message"=>"Une exception a été levée lors de la requête : ".$th->getMessage()
         ]);
        }
 
     }
}
