<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Partenaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RequeteAjaxAdminBesoinsUnivController extends Controller
{
    public function getlistpartenairepotregion(Request $request){

        $region = $request->region_choisi;


        $all_partenaire_parRegion = Partenaire::
            join('pays','partenaires.pays_id','=','pays.id')
            ->where('pays.continent',"like",DB::raw("'%$region%'"))
            ->select('partenaires.*')->get();


        return response()->json([
            "listpartenaire"=>$all_partenaire_parRegion,
        ]);
    }


    /**
     * Mettre en session des partenaires potentiels
     */
    public function mettreSessionPartenairePotentiel(Request $request){

        $tab_list_partenaires_potentiels = $request->list_partenaires_potentiels??[];

        $messages = [];
        $list_partenaires_potentiels_objet = [];


        if(session()->has("list_partenaires_potentiels")){

            foreach($tab_list_partenaires_potentiels as $partenaire_id){

                if(!in_array($partenaire_id, session()->get("list_partenaires_potentiels"))){

                    session()->push("list_partenaires_potentiels", $partenaire_id);
                    session()->push("list_partenaires_potentiels_objet", Partenaire::find($partenaire_id));

                    $list_partenaires_potentiels_objet[] = Partenaire::find($partenaire_id);
                    $messages[]=["message"=>" Partenaire bien ajouté","code"=>0];
                }
                else{

                    $messages[] = [
                        "message"=> Partenaire::find($partenaire_id)->intitule." est déjà ajouté ",
                        "code"=>1
                    ];
                }
            }

        }
        else{

            $messages[]=["message"=>" Partenaire bien ajouté","code"=>0];
            session()->put("list_partenaires_potentiels",$tab_list_partenaires_potentiels);



            foreach($tab_list_partenaires_potentiels as $partenaire_id){

                $list_partenaires_potentiels_objet[] = Partenaire::find($partenaire_id);
            }

            session()->put("list_partenaires_potentiels_objet",$list_partenaires_potentiels_objet);
        }


        return response()->json([
            "list_partenaires"=>$list_partenaires_potentiels_objet,
            "messages"=>$messages
        ]);


    }

    /**
     * Supprimer un partenaire potentiel
     */

     function supprimerPartenairePotentiel(Request $request){

        $id_partenaire = $request->id_partenaire;

        $list_partenaires_potentiels_objet_new = [];
        $list_partenaires_potentiels_ids_new = [];

        foreach(session()->get("list_partenaires_potentiels") as $partenaire_id){


            if($id_partenaire != $partenaire_id){

                $list_partenaires_potentiels_ids_new[] = $partenaire_id;
                $list_partenaires_potentiels_objet_new[] = Partenaire::find($partenaire_id);

            }
        }


        session()->put("list_partenaires_potentiels", $list_partenaires_potentiels_ids_new);
        session()->put("list_partenaires_potentiels_objet", $list_partenaires_potentiels_objet_new);


        return response()->json([
            "message"=>"Bien supprimé..."
        ]);
     }


     /**
      * Get liste partenaires potentiels OL
      */

      function getListPartenairesPotentielsOL(Request $request){

        $all_options_ol = "<h5>Liste des universités choisies</h5><ol>";

        if(session()->has("list_partenaires_potentiels_objet")){

            foreach(session()->get("list_partenaires_potentiels_objet") as $partenaire){


                $all_options_ol.="<li> <a href='#'>".$partenaire->intitule."</a></li>";
            }
        }

        $all_options_ol.="</ol>";

        return $all_options_ol;
      }

      /**
     * Mettre en session les types de besoins
     */
    public function mettreSessionListBesoin(Request $request){
        $list_besoin  = $request->type_besoin_ok;
        $description_besoin = $request->description_besoin;
        $tab_typebesoin = ["besoin"=>$list_besoin,"description"=>$description_besoin];
        if(session()->has('besoin_description')){
            session()->push('besoin_description',$tab_typebesoin);

        }else{
            session()->put('besoin_description',[$tab_typebesoin]);
        }

        return response()->json([
            "message"=>$message?? "type besoin bien ajouté",
            "code_erreur"=>$code_erreur??0,
            "tab_typebesoin"=>$tab_typebesoin,
            "numero_ligne"=>count(session()->get('besoin_description'))

        ]);
    }

    function getListBesoinOL(Request $request){

        $all_options_ol = "<h5>Liste des besoins choisis</h5><ol>";

        if(session()->has("besoin_description")){

            foreach(session()->get("besoin_description") as $typebes){


                $all_options_ol.="<li> <a href='#'>".$typebes["besoin"] ."</a></li>";
            }
        }

        $all_options_ol.="</ol>";

        return $all_options_ol;
      }

}
