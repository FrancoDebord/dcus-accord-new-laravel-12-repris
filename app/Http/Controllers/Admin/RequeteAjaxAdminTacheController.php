<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\AccordCooperation;
use App\Models\ActionProjet;
use App\Models\ActiviteActionProjet;
use App\Models\ObjectifSpecifique;
use App\Models\Projet;
use App\Models\TacheActivite;
use Illuminate\Http\Request;

class RequeteAjaxAdminTacheController extends Controller
{


    /**
     * sélection de projet par accord
     */

    function getProjetListParAccordId(Request $request){

        $id_accord = $request->accord_id;

        $accord = AccordCooperation::find($id_accord);

        $all_projets = Projet::all();

        if($accord){

            $all_projets = $accord->listProjetsAccord()->get();

            session()->put("id_accord", $id_accord);
        }

        session()->put("all_projets",$all_projets);

        return response()->json([
            "all_projets"=>$all_projets
        ]);
    }


    /**
     * Selectionne les actions à partir de l'objectif spécifique
     */

    function getListActionsObjectifSpecifiqueTache(Request $request){


        $objectif_specifique_id = $request->objectif_specifique_id;

        $obj_specifique_concerne = ObjectifSpecifique::find($objectif_specifique_id);

        $list_actions = [];

        if($obj_specifique_concerne){

            $list_actions = $obj_specifique_concerne->listeActionsObjectifSpecifique()->get();


        }
        else{

            $message ="L'objectif spécifique que vous prenez n'existe pas...";
            $code_erreur = 1;
        }

        session()->put("objectif_specifique_selectionne",$objectif_specifique_id);

        session()->put("list_actions_objectif_specifique_tache",$list_actions);


        return response()->json([

            "message"=>$message??"",
            "code_erreur"=>$code_erreur??0,
            "list_actions"=>$list_actions

        ]);
    }



    /**
     * Selectionne les activités à partir de l'action
     */

    function getListActivitesAction(Request $request){


        $action_id = $request->action_id;

        $action_concernee = ActionProjet::find($action_id);

        $list_activites = [];

        if($action_concernee){

            $list_activites = $action_concernee->listeActivites()->get();


        }
        else{

            $message ="L'action que vous prenez n'existe pas...";
            $code_erreur = 1;
        }

        session()->put("action_selectionnee",$action_id);

        session()->put("list_activites_actions_tache",$list_activites);


        return response()->json([

            "message"=>$message??"",
            "code_erreur"=>$code_erreur??0,
            "list_activites"=>$list_activites

        ]);
    }



    /**
     * Selectionne les tâches à partir de l'activité
     */

    function getListTachesActivite(Request $request){


        $activite_id = $request->activite_id;

        $activite_concernee = ActiviteActionProjet::find($activite_id);

        $list_taches = [];

        if($activite_concernee){

            $list_taches =TacheActivite::with([
                "structureAssociee","structureResponsable","activiteConcernee"
            ])->where("activite_obj_spec_id",$activite_id)
            ->get();


            foreach ($list_taches as $key => $tache) {

                $list_taches [$key]->url_edit = route("taches-activites.edit",$tache->id);
                $list_taches [$key]->url_show = route("taches-activites.show",$tache->id);
                $list_taches [$key]->date_debut = date("d/m/Y", strtotime($tache->date_debut));
                $list_taches [$key]->date_fin = date("d/m/Y", strtotime($tache->date_fin));
            }


        }
        else{

            $message ="L'activité que vous prenez n'existe pas...";
            $code_erreur = 1;
        }

        session()->put("activite_selectionnee",$activite_id);

        session()->put("list_taches_activites",$list_taches);


        return response()->json([

            "message"=>$message??"",
            "code_erreur"=>$code_erreur??0,
            "list_taches"=>$list_taches

        ]);
    }


    /**
     * Mettre en session id activite selectionnée
     */

    function mettreEnSessionActiviteSelectionnee(Request $request){

        $activite_id = $request->activite_id;

        session()->put("activite_selectionnee",$activite_id);

        return response()->json([
            "message"=>"okay",

        ]);
    }


    /**
     * Supprimer tâche
     */

    function supprimerTacheBaseDeDonnees(Request $request){

        $id_tache = $request->id_tache;

        $tache_a_supprimer = TacheActivite::find($id_tache);

        if($tache_a_supprimer){



            TacheActivite::destroy($id_tache);

            $activite_id = session()->get("activite_selectionnee");

            $list_taches = TacheActivite::where("activite_obj_spec_id",$activite_id)
            ->get();

            foreach ($list_taches as $key => $tache) {

                $list_taches [$key]->url_edit = route("taches-activites.edit",$tache->id);
                $list_taches [$key]->url_show = route("taches-activites.show",$tache->id);
                $list_taches [$key]->date_debut = date("d/m/Y", strtotime($tache->date_debut));
                $list_taches [$key]->date_fin = date("d/m/Y", strtotime($tache->date_fin));
            }

            session()->put("list_taches_activites",$list_taches);

        }
        else
        {
            $message="La tâche que vous voulez supprimer n'existe pas...";
            $code_erreur=1;
        }

        return response()->json([

            "message"=>$message??"Suppression effectuée...",
            "code_erreur"=>$code_erreur??0
        ]);
    }


     /**
     * Modifier l'intitulé d'une tache
     */

    function editerIntituleATache(Request $request){

        $tache_id_edit = $request->tache_id_edit;
        $tache_intitule_edit = $request->tache_intitule_edit;

        $tache_a_modifier = TacheActivite::find($tache_id_edit);

        if($tache_a_modifier){

            $tache_a_modifier->intitule = $tache_intitule_edit;

            $tache_a_modifier->save();
        }
        else
        {
            $message="La tâche que vous voulez modifier n'existe pas...";
            $code_erreur=1;
        }


        return response()->json([
            "message"=>$message??"Modification bien effectuée...",
            "code_erreur"=>$code_erreur??0
        ]);
    }



     /**
     * Modifier l'evolution d'une tache
     */

    function modifierPourcentageExecutionTache(Request $request){

        $tache_id_edit = $request->tache_id_edit;
        $pourcentage_execution = $request->pourcentage_execution;
        $etat_execution = $request->etat_execution;

        $tache_a_modifier = TacheActivite::find($tache_id_edit);

        if($tache_a_modifier){

            $tache_a_modifier->pourcentage_execution = $pourcentage_execution;
            $tache_a_modifier->etat_execution = $etat_execution;

            $tache_a_modifier->save();
        }
        else
        {
            $message="La tâche que vous voulez modifier n'existe pas...";
            $code_erreur=1;
        }


        return response()->json([
            "message"=>$message??"Modification bien effectuée...",
            "code_erreur"=>$code_erreur??0
        ]);
    }

}
