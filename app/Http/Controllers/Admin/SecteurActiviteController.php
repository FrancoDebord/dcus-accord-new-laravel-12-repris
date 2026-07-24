<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\SecteurActiviteProjet;
use Illuminate\Http\Request;

class SecteurActiviteController extends Controller
{
    //

    function createOrUpdateSecteur(Request $request){


        $result=false;
        $code_erreur = 0;

        if(!empty($request->id)){


            $secteur = SecteurActiviteProjet::find($request->id);

            if($secteur){

                $result = $secteur->update($request->all());
            }
        }
        else
        {
            $result = SecteurActiviteProjet::create($request->all());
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
     *Activer et désactiver un secteur
     */

    function activerDesactiverSecteur(Request $request){

        $id_secteur = $request->id;
        $active = $request->active;

        $code_erreur=0;

        $secteur = SecteurActiviteProjet::find($id_secteur);

        if($secteur){

            $secteur->active = $active=="oui"?"non":"oui";

            $secteur->save();
        }
        else{
            $code_erreur=1;
        }

        return response()->json([
            "code_erreur"=>$code_erreur
        ]);

    }


    /**
     * Supprimer un secteur
     */
    function supprimerSecteur(Request $request){


        $code_erreur=0;

        $id = $request->id;
        $secteur = SecteurActiviteProjet::find($id);
        if($secteur){

            $n_rows = SecteurActiviteProjet::destroy($id);

            if(!$n_rows){

                $code_erreur=1;
            }
        }

        return response()->json([
            "code_erreur"=>$code_erreur
        ]);
    }

}
