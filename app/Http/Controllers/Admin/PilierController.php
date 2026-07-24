<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Pilier;
use Illuminate\Http\Request;

class PilierController extends Controller
{
    //

    function createOrUpdatePilier(Request $request){


        $result=false;
        $code_erreur = 0;

        if(!empty($request->id)){


            $nature = Pilier::find($request->id);

            if($nature){

                $result = $nature->update($request->all());
            }
        }
        else
        {
            $result = Pilier::create($request->all());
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

    function activerDesactiverPilier(Request $request){

        $id_pilier = $request->id;
        $active = $request->active;

        $code_erreur=0;

        $nature = Pilier::find($id_pilier);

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
    function supprimerPilier(Request $request){


        $code_erreur=0;

        $id = $request->id;
        $nature = Pilier::find($id);
        if($nature){

            $n_rows = Pilier::destroy($id);

            if(!$n_rows){

                $code_erreur=1;
            }
        }

        return response()->json([
            "code_erreur"=>$code_erreur
        ]);
    }


}
