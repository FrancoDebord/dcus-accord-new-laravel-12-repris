<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\ActionProjet;
use App\Models\ActiviteActionProjet;
use App\Models\ObjectifSpecifique;
use App\Models\Projet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RequeteAjaxAdmin2Controller extends Controller
{
    //

    function getListObjectifSpecifiquesProjet(Request $request){


        $projet_id = $request->projet_id;

        $projet_concerne = Projet::find($projet_id);

        $list_objectifs_specifiques = [];

        if($projet_concerne){

            $list_objectifs_specifiques = $projet_concerne->listeObjectifsSpecifiques()->get();


        }
        else{

            $message ="Le projet que vous prenez n'existe pas...";
            $code_erreur = 1;
        }

        session()->put("id_projet",$projet_id);

        session()->put("objectifs_specifiques_projet_session",$list_objectifs_specifiques);


        return response()->json([

            "message"=>$message??"",
            "code_erreur"=>$code_erreur??0,
            "list_objectifs_specifiques"=>$list_objectifs_specifiques

        ]);
    }


    /**
     * La liste des actions à partir des objectifs spécifiques
     */

    function getListActionsObjectifSpecifique(Request $request){


        $objectif_specifique_id_action = $request->objectif_specifique_id_action;

        $objectif_specifique_concerne = ObjectifSpecifique::find($objectif_specifique_id_action);

        $list_actions= [];

        if($objectif_specifique_concerne){

            $list_actions = ActionProjet::with("listeActivites")
            ->where("objectif_specifique_id",$objectif_specifique_id_action)
            ->get()
            ->map(function($action){

                $action->action_view_link = route("actions.show",$action->id);
                return $action;
            });;

        }
        else{

            $message ="L'objectif spécifique que vous prenez n'existe pas...";
            $code_erreur = 1;
        }

        session()->put("objectif_specifique_selectionne",$objectif_specifique_id_action);

        session()->put("list_actions_activites",$list_actions);


        return response()->json([

            "message"=>$message??"",
            "code_erreur"=>$code_erreur??0,
            "list_actions"=>$list_actions,
            "objectif_specifique_id_action"=>$objectif_specifique_id_action

        ]);
    }



    /**
     * Verifier si les activités en session n'ont pas encore été enregistrées ou pas
     */

    function verifierSiActivitesEnregistrees(){

        return session()->has("list_activites_actions");
    }

     /**
     * Effacer la variable de session des activites 
     */

    function effacerSessionActivites(){

        session()->forget("list_activites_actions");

        return 1;
    }


    /**
     * Mettre en session une activité d'une action
     */

    function mettreEnSessionActivite(Request $request){

        $intitule_activite = $request->intitule_activite;

        if(session()->has("list_activites_actions")){


            if(in_array($intitule_activite, session()->get("list_activites_actions"))){

                $message="Cette activité est déjà renseignée...";
                $code_erreur =1;
            }
            else{

                session()->push("list_activites_actions",$intitule_activite);
            }

        }
        else
        {
            session()->put("list_activites_actions",[$intitule_activite]);

        }

        
        return response()->json([
            "message"=>$message?? "activité bien ajoutée",
            "code_erreur"=>$code_erreur??0,
            "numero_ligne"=> count(session()->get("list_activites_actions"))-1
        ]);
    }


    /**
     * 
     */

    function  deleteActiviteDialog(Request $request){

        $id_ligne = $request->id_ligne;

        $list_activites = session()->get("list_activites_actions");

        $list_activites_new = [];

        for($i=0; $i < count($list_activites); ++$i){


            if($i != $id_ligne){

                $list_activites_new[] = $list_activites[$i];
            }
        }

        session()->put("list_activites_actions",$list_activites_new);

        return response()->json([
            "message"=>"Supprimé",
            "ligne"=>$id_ligne
        ]);

    }



     /**
     * Enregistrer les actions d'un objectif spécifique
     */

    function enregistrerActivitesAction(Request $request){

        $action_id = $request->action_id;

        if(session()->has("list_activites_actions")){


            foreach (session()->get("list_activites_actions") as $key => $activite) {
                
                $activite_obj = new ActiviteActionProjet();

                $activite_obj->intitule = $activite;
                $activite_obj->actions_obj_specifique_id = $action_id;
                $activite_obj->save();

            }

            session()->forget("list_activites_actions") ;
        }
        else
        {
            $message="Aucune activité n'est encore ajoutée...";
            $code_erreur = 1;
        }

        return response()->json([
            "message"=>$message??"Les activités ont été bien enregistrées...",
            "code_erreur"=>$code_erreur??0
        ]);


    }



     /**
     * Supprimer activté
     */

    function supprimerActiviteFromBaseDeDonnees(Request $request){

        $id_activite = $request->id_activite;

        $activite_a_supprimer = ActiviteActionProjet::find($id_activite);

        if($activite_a_supprimer){

            //on supprime les tâches qui vont avec
            DB::table('tache_activites')
            ->where("activite_obj_spec_id", $id_activite)
            ->delete();

            ActiviteActionProjet::destroy($id_activite);

            $objectif_specifique_id = session()->get("objectif_specifique_selectionne");

            $list_actions_activites = ActionProjet::with("listeActivites")
            ->where("objectif_specifique_id",$objectif_specifique_id)
            ->get();
    
            session()->put("list_actions_activites",$list_actions_activites);
    
        }
        else
        {
            $message="L'activité que vous voulez supprimer n'existe pas...";
            $code_erreur=1;
        }

        return response()->json([

            "message"=>$message??"Suppression effectuée...",
            "code_erreur"=>$code_erreur??0
        ]);
    }




    /**
     * Modifier l'intitulé d'un objectif
     */

    function editerIntituleActivite(Request $request){

        $activite_id_edit = $request->activite_id_edit;
        $activite_intitule_edit = $request->activite_intitule_edit;

        $activite_a_modifier = ActiviteActionProjet::find($activite_id_edit);

        if($activite_a_modifier){

            $activite_a_modifier->intitule = $activite_intitule_edit;

            $activite_a_modifier->save();
        }
        else
        {
            $message="L'activité que vous voulez modifier n'existe pas...";
            $code_erreur=1;
        }


        return response()->json([
            "message"=>$message??"Modification bien effectuée...",
            "code_erreur"=>$code_erreur??0
        ]);
    }



}
