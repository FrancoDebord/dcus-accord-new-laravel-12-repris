<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\OrganeTutelle;
use Illuminate\Http\Request;

class OrganeTutelleController extends Controller
{

    function createOrUpdateOrganeTutelle(Request $request){


        $result=false;
        $code_erreur = 0;

        if(!empty($request->id)){


            $nature = OrganeTutelle::find($request->id);

            if($nature){

                $result = $nature->update($request->all());
            }
        }
        else
        {
            $result = OrganeTutelle::create($request->all());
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

    function activerDesactiverOrganeTutelle(Request $request){

        $id_organe = $request->id;
        $active = $request->active;

        $code_erreur=0;

        $nature = OrganeTutelle::find($id_organe);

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
    function supprimerOrganeTutelle(Request $request){


        $code_erreur=0;

        $id = $request->id;
        $nature = OrganeTutelle::find($id);
        if($nature){

            $n_rows = OrganeTutelle::destroy($id);

            if(!$n_rows){

                $code_erreur=1;
            }
        }

        return response()->json([
            "code_erreur"=>$code_erreur
        ]);
    }
}
