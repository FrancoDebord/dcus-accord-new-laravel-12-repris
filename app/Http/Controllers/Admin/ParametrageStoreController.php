<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\EtapeAccord;
use Illuminate\Http\Request;

class ParametrageStoreController extends Controller
{
    //

    function createOrUpdateEtapeAccord(Request $request){


        $result=false;
        $code_erreur = 0;

        if(!empty($request->id)){


            $etape = EtapeAccord::find($request->id);

            if($etape){

                $result = $etape->update($request->all());
            }
        }
        else
        {
            $result = EtapeAccord::create($request->all());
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

    function activerDesactiverEtapeAccord(Request $request){

        $id_etape_accord = $request->id;
        $active_use = $request->active_use;

        $code_erreur=0;

        $etape = EtapeAccord::find($id_etape_accord);

        if($etape){

            $etape->active_use = $active_use=="oui"?"non":"oui";

            $etape->save();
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
    function supprimerEtapeAccord(Request $request){


        $code_erreur=0;

        $id = $request->id;
        $etape = EtapeAccord::find($id);
        if($etape){

            $n_rows = EtapeAccord::destroy($id);

            if(!$n_rows){

                $code_erreur=1;
            }
        }

        return response()->json([
            "code_erreur"=>$code_erreur
        ]);
    }
}
