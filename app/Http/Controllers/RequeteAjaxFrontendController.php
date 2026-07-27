<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RequeteAjaxFrontendController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware("cors");
        
    }

    function augmenter_nb_vues_accord(Request $request){

        $id_accord = $request->id_accord;


        DB::connection('new')->table('accords')
        ->where("id",$id_accord)
        ->increment('nb_vues');

        return response()->json([
            "message"=>"Nombre de vues augmenté",
            "code_erreur"=>0
        ]);
    }


    function augmenter_nb_download_accord(Request $request){

        $id_accord = $request->id_accord;


        DB::connection('new')->table('accords')
        ->where("id",$id_accord)
        ->increment('nb_telechargements');

        return response()->json([
            "message"=>"Nombre de download augmenté",
            "code_erreur"=>0
        ]);
    }
}
