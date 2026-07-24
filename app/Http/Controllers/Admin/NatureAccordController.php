<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\NatureAccord;
use Illuminate\Http\Request;

class NatureAccordController extends Controller
{
    //

    function createOrUpdateNatureAccord(Request $request){


        $result=false;
        $code_erreur = 0;

        if(!empty($request->id)){


            $nature = NatureAccord::find($request->id);

            if($nature){

                $result = $nature->update($request->all());
            }
        }
        else
        {
            $result = NatureAccord::create($request->all());
        }


        if(!$result){

            $code_erreur = 1;
        }

        return response()->json([

            "code_erreur"=>$code_erreur,
            "message"=>""
        ]);
    }


    /**
     *Activer et désactiver une étape
     */

    function activerDesactiverNatureAccord(Request $request){

        $id_nature = $request->id;
        $active = $request->active;

        $code_erreur=0;

        $nature = NatureAccord::find($id_nature);

        if($nature){

            $nature->active = $active=="oui"?"non":"oui";

            $nature->save();
        }
        else{
            $code_erreur=1;
        }

        return response()->json([
            "code_erreur"=>$code_erreur
        ]);

    }


    /**
     * Supprimer une étape d'accord
     */
    function supprimerNatureAccord(Request $request){


        $code_erreur=0;

        $id = $request->id;
        $nature = NatureAccord::find($id);
        if($nature){

            $n_rows = NatureAccord::destroy($id);

            if(!$n_rows){

                $code_erreur=1;
            }
        }

        return response()->json([
            "code_erreur"=>$code_erreur
        ]);
    }

}
