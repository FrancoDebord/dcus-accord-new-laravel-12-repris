<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\TypeBesoin;
use Illuminate\Http\Request;
use Mockery\Matcher\Type;

class TypeBesoinController extends Controller
{

    function sauvegarderTypeBesoinsParDefaut(){

        $list_types_besoins = [
            "Besoins dans le domaine de formation",
            "Besoins dans le domaine de recherche",
            "Besoins dans le domaine des NTIC",

        ];

        foreach ($list_types_besoins as $key => $besoin) {

            $besoin_existe =  TypeBesoin::where("libelle_besoin",$besoin)->first();


            if($besoin_existe == null){

                $besoin = TypeBesoin::create([
                    "libelle_besoin"=>$besoin,
                    "active_besoin"=>"oui"
                    ]);
            }
        }

        return response()->json(["message"=>"Enregistré..."]);

    }



    function createOrUpdateTypeBesoin(Request $request){


        $result=false;
        $code_erreur = 0;

        if(!empty($request->id)){


            $type_besoin = TypeBesoin::find($request->id);

            if($type_besoin){

                $result = $type_besoin->update($request->all());
            }
        }
        else
        {
            $result = TypeBesoin::create($request->all());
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
     *Activer et désactiver un type de besoin
     */

    function activerDesactiverTypeBesoin(Request $request){

        $id_type_besoin = $request->id;
        $active = $request->active;

        $code_erreur=0;

        $type_besoin = TypeBesoin::find($id_type_besoin);

        if($type_besoin){

            $type_besoin->active_besoin = $active=="oui"?"non":"oui";

            $type_besoin->save();
        }
        else{
            $code_erreur=1;
        }

        return response()->json([
            "code_erreur"=>$code_erreur
        ]);

    }



    /**
     * Supprimer un type de besoin
     */
    function supprimerTypeBesoin(Request $request){


        $code_erreur=0;

        $id = $request->id;
        $type_besoin = TypeBesoin::find($id);
        if($type_besoin){

            $n_rows = TypeBesoin::destroy($id);

            if(!$n_rows){

                $code_erreur=1;
            }
        }

        return response()->json([
            "code_erreur"=>$code_erreur
        ]);
    }



}


