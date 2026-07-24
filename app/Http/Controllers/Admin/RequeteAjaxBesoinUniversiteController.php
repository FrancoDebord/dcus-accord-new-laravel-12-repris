<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\StructureAffilieePartenaire;
use Illuminate\Http\Request;

class RequeteAjaxBesoinUniversiteController extends Controller
{
    //


    function getStructuresAffilieesDemandeurBesoin(Request $request){


        $id_demandeur = $request->id_demandeur;


        $list_structures = StructureAffilieePartenaire::where("partenaire_id",$id_demandeur)
        ->orderBy("sigle","asc")
        ->get();

        return response()->json(
            compact("list_structures")
        );
    }
}
