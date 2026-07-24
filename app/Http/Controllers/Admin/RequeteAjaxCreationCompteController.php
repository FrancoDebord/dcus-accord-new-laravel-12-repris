<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Partenaire;
use App\Models\StructureAffilieePartenaire;
use Illuminate\Http\Request;

class RequeteAjaxCreationCompteController extends Controller
{
    //

    function __construct()
    {
        
    }

    function getListStructuresAffiliees(Request $request){

        $tab_universites = $request->tab_universites;

        
        $partenaires_list_structures_affiliees = Partenaire::with(
            "listStructuresAffiliees"
            )->whereIn("id",$tab_universites)->get();
            
            // dd($list_structures_affiliees);
        // $list_structures_affiliees = StructureAffilieePartenaire::whereIn("partenaire_id",$tab_universites)->get();

        $message = "ok";

        session()->put("partenaires_list_structures_affiliees",$partenaires_list_structures_affiliees);

        return response()->json(
            compact("partenaires_list_structures_affiliees","message")
        );
    }
}
