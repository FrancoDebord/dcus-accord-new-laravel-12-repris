<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\ObjectifPlanStrategiqueStructure;
use Illuminate\Http\Request;

class ObjectifPlanStrategiqueController extends Controller
{
    //

    function createOrUpdateObjectifPlanStrategique(Request $request){


        $result=false;
        $code_erreur = 0;

        if(!empty($request->id)){


            $nature = ObjectifPlanStrategiqueStructure::find($request->id);

            if($nature){

                $result = $nature->update($request->all());
            }
        }
        else
        {
            $result = ObjectifPlanStrategiqueStructure::create($request->all());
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

    function activerDesactiverObjectifPlanStrategique(Request $request){

        $id_obj_plan = $request->id;
        $active = $request->active;

        $code_erreur=0;

        $nature = ObjectifPlanStrategiqueStructure::find($id_obj_plan);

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
    function supprimerObjectifPlanStrategique(Request $request){


        $code_erreur=0;

        $id = $request->id;
        $nature = ObjectifPlanStrategiqueStructure::find($id);
        if($nature){

            $n_rows = ObjectifPlanStrategiqueStructure::destroy($id);

            if(!$n_rows){

                $code_erreur=1;
            }
        }

        return response()->json([
            "code_erreur"=>$code_erreur
        ]);
    }


}
