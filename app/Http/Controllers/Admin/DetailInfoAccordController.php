<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\AccordCooperation;
use App\Models\ActionProjet;
use App\Models\ActiviteActionProjet;
use App\Models\ObjectifSpecifique;
use App\Models\Projet;
use App\Models\ResultatAttendu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DetailInfoAccordController extends Controller
{


    function detailListProjetsAccords(Request $request)
    {

        if (!Auth::user()->hasPermission("projet","read")){

            abort(403);
        }

        $id_accord = $request->id_accord;

        $accord_cooperation = AccordCooperation::find($id_accord);
        $list_projets = [];

        $list_projets_statistiques = [];
        $list_projets_composantes_statistiques = [];
        $list_pourcentages_execution = [];

        if ($accord_cooperation) {

            $list_projets = $accord_cooperation->listProjetsAccord()->get();

            foreach ($list_projets as $key => $projet) {

                $nombre_composante=0;

                if($projet){

                    //liste des objectifs spécifiques
                    $list_objectifs_specifiques = ObjectifSpecifique::with([
                        "listeActionsObjectifSpecifique",
    
                    ])->where("projet_id", $projet->id)->get();
    
                    $list_projets[$key]->list_objectifs_specifiques =  $list_objectifs_specifiques;
    
                    $nombre_composante+=count($list_objectifs_specifiques);
                    //liste des résultats attendus
                    $list_resultats_attendus = ResultatAttendu::where("projet_id", $projet->id)->get();
                    $list_projets[$key]->list_resultats_attendus =  $list_resultats_attendus;
    
                    $nombre_composante+=count($list_resultats_attendus);
    
                    $count_actions = DB::table('actions_obj_specifiques')
                        ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
                        ->join("projets", "objectif_specifiques.projet_id", "=", "projets.id")
                        ->where("projets.id", $projet->id)
                        ->count();

                        $list_projets[$key]->count_actions = $count_actions;

                        $nombre_composante+=$count_actions;
                        
                        $count_activites = DB::table('activite_relatives_actions')
                        ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
                        ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
                        ->join("projets", "objectif_specifiques.projet_id", "=", "projets.id")
                        ->where("projets.id", $projet->id)
                        ->count();
                        
                        $list_projets[$key]->count_activites = $count_activites;
                        $nombre_composante+=$count_activites;
                        
                        
                    $count_taches = DB::table('tache_activites')
                    ->join("activite_relatives_actions", "activite_relatives_actions.id", "=", "tache_activites.activite_obj_spec_id")
                        ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
                        ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
                        ->join("projets", "objectif_specifiques.projet_id", "=", "projets.id")
                        ->where("projets.id", $projet->id)
                        ->count();
                        
    
                        $list_projets[$key]->count_taches = $count_taches;
                        $nombre_composante+=$count_taches;
                        
                        $pourcentage_execution = DB::table('tache_activites')
                        ->join("activite_relatives_actions", "activite_relatives_actions.id", "=", "tache_activites.activite_obj_spec_id")
                        ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
                        ->join("objectif_specifiques", "objectif_specifiques.id", "=", "actions_obj_specifiques.objectif_specifique_id")
                        // ->join("objectif_specifiques","objectif_specifiques.id","=","actions_obj_specifiques.objectif_specifique_id")
                        ->join("projets", "projets.id", "=", "objectif_specifiques.projet_id")
                        ->where("projet_id", $projet->id)
                        ->avg("pourcentage_execution");
                        
                        
                        $etat_execution = $pourcentage_execution < 100 ? "En cours " : "Terminé";
                        
                        $list_projets[$key]->pourcentage_execution =  round($pourcentage_execution, 2);;
                        $list_projets[$key]->etat_execution = $etat_execution;

                        $list_projets_statistiques[] = $projet->intitule_projet;
                        $list_projets_composantes_statistiques[] = $nombre_composante;
                        $list_pourcentages_execution[] = $pourcentage_execution;
    
                }
            }
        }

        if($request->ajax()){

            return response()->json(
                compact("list_projets_statistiques","list_pourcentages_execution", "list_projets_composantes_statistiques","id_accord")
            );
        }
        else
        {

            return view("admin.detail-statistique.detail-list-projets-accord",
                compact("id_accord", "list_projets","accord_cooperation","list_pourcentages_execution", "list_projets_statistiques","list_projets_composantes_statistiques"));
        }

    }



    function detailObjectifsSpecifiquesProjetAccord(Request $request)
    {


        if (!Auth::user()->hasPermission("objectif_specifique","read")){

            abort(403);
        }


        $id_accord = $request->id_accord;

        $id_projet = $request->id_projet;

        $projet = Projet::find($id_projet);
        $accord_cooperation = AccordCooperation::find($id_accord);


        $list_objectifs_specifiques_projets = [];

        $list_projets_statistiques = [];
        $list_projets_composantes_statistiques = [];
        $list_pourcentages_execution = [];

        if($accord_cooperation && !$projet){

            $list_objectifs_specifiques_projets = DB::table('objectif_specifiques')
            ->join("projets","projets.id","=","objectif_specifiques.projet_id")
            ->join("accord_cooperations","accord_cooperations.id","=","projets.accord_cooperation_id")
            ->select("objectif_specifiques.*")
            ->get();



        }elseif ($projet) {

            $list_objectifs_specifiques_projets = $projet->listeObjectifsSpecifiques()->get();
        }



            foreach ($list_objectifs_specifiques_projets as $key => $obj) {

                $nombre_composante=0;

                if($obj){

    
                    $count_actions = DB::table('actions_obj_specifiques')
                        ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
                        ->where("objectif_specifique_id", $obj->id)
                        ->count();

                        $list_objectifs_specifiques_projets[$key]->count_actions = $count_actions;

                        $nombre_composante+=$count_actions;
                        
                        $count_activites = DB::table('activite_relatives_actions')
                        ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
                        ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
                        ->where("objectif_specifiques.id", $obj->id)
                        ->count();
                        
                        $list_objectifs_specifiques_projets[$key]->count_activites = $count_activites;
                        $nombre_composante+=$count_activites;
                        
                        
                    $count_taches = DB::table('tache_activites')
                    ->join("activite_relatives_actions", "activite_relatives_actions.id", "=", "tache_activites.activite_obj_spec_id")
                        ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
                        ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
                        ->where("objectif_specifiques.id", $obj->id)
                        ->count();
                        
    
                        $list_objectifs_specifiques_projets[$key]->count_taches = $count_taches;
                        $nombre_composante+=$count_taches;
                        
                        $pourcentage_execution = DB::table('tache_activites')
                        ->join("activite_relatives_actions", "activite_relatives_actions.id", "=", "tache_activites.activite_obj_spec_id")
                        ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
                        ->join("objectif_specifiques", "objectif_specifiques.id", "=", "actions_obj_specifiques.objectif_specifique_id")
                        ->where("objectif_specifiques.id", $obj->id)
                        ->avg("pourcentage_execution");
                        
                        
                        $etat_execution = $pourcentage_execution < 100 ? "En cours " : "Terminé";
                        
                        $list_objectifs_specifiques_projets[$key]->pourcentage_execution =  round($pourcentage_execution, 2);;
                        $list_objectifs_specifiques_projets[$key]->etat_execution = $etat_execution;

                        $list_projets_statistiques[] = $obj->intitule;
                        $list_projets_composantes_statistiques[] = $nombre_composante;
                        $list_pourcentages_execution[] = $pourcentage_execution;
    
                }
        }

        if($request->ajax()){

            return response()->json(
                compact("list_projets_statistiques","list_pourcentages_execution", "list_projets_composantes_statistiques","id_projet")
            );
        }
        else
        {

            return view("admin.detail-statistique.detail-list-objectifs-specifiques",
                compact("id_projet", "id_accord","accord_cooperation", "list_objectifs_specifiques_projets","projet","list_pourcentages_execution", "list_projets_statistiques","list_projets_composantes_statistiques"));
        }

    }
    

    /**
     * 
     */
    
    function detailActionsObjectifSpecifiqueProjetAccord(Request $request)
    {
        
        if (!Auth::user()->hasPermission("actions","read")){

            abort(403);
        }
        
        $id_obj_specifique = $request->id_obj_specifique;
        $id_projet = $request->id_projet;
        $id_accord = $request->id_accord;
        
        $projet = Projet::find($id_projet);
        $accord_cooperation = AccordCooperation::find($id_accord);
        

        $objectif_specifique = ObjectifSpecifique::find($id_obj_specifique);
        $list_actions_obj_projets = [];

        $list_projets_statistiques = [];
        $list_projets_composantes_statistiques = [];
        $list_pourcentages_execution = [];


        if($accord_cooperation && !$projet && !$objectif_specifique){

            
            $list_actions_obj_projets = DB::table('actions_obj_specifiques')
            ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
            ->join("projets", "projets.id", "=", "objectif_specifiques.projet_id")
            ->where("accord_cooperation_id", $accord_cooperation->id)
            ->select("actions_obj_specifiques.*")
            ->get();

            
        }
        elseif($projet && !$objectif_specifique){

            
            $list_actions_obj_projets = DB::table('actions_obj_specifiques')
            ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
            ->join("projets", "projets.id", "=", "objectif_specifiques.projet_id")
            ->where("projet_id", $projet->id)
            ->select("actions_obj_specifiques.*")
            ->get();

            
        }
        elseif ($objectif_specifique) {

            $list_actions_obj_projets = $objectif_specifique->listeActionsObjectifSpecifique()->get();

        
    }



        foreach ($list_actions_obj_projets as $key => $action) {

                $nombre_composante=0;

                if($action){



                    $count_activites = DB::table('activite_relatives_actions')
                    ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
                    ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
                    ->where("actions_obj_specifiques.id", $action->id)
                    ->count();
                        
                        $list_actions_obj_projets[$key]->count_activites = $count_activites;
                        $nombre_composante+=$count_activites;
                        
                        

                        $count_taches = DB::table('tache_activites')
                        ->join("activite_relatives_actions", "activite_relatives_actions.id", "=", "tache_activites.activite_obj_spec_id")
                            ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
                            ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
                        ->where("actions_obj_specifiques.id", $action->id)
                        ->count();
                     
                    
                        
    
                        $list_actions_obj_projets[$key]->count_taches = $count_taches;
                        $nombre_composante+=$count_taches;
                        

                  
                            
                        $pourcentage_execution = DB::table('tache_activites')
                        ->join("activite_relatives_actions", "activite_relatives_actions.id", "=", "tache_activites.activite_obj_spec_id")
                        ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
                        ->join("objectif_specifiques", "objectif_specifiques.id", "=", "actions_obj_specifiques.objectif_specifique_id")
                        
                        ->join("projets", "projets.id", "=", "objectif_specifiques.projet_id")
                        ->where("actions_obj_specifiques.id", $action->id)
                        ->avg("pourcentage_execution");

                       
                        
                        $etat_execution = $pourcentage_execution < 100 ? "En cours " : "Terminé";
                        
                        $list_actions_obj_projets[$key]->pourcentage_execution =  round($pourcentage_execution, 2);;
                        $list_actions_obj_projets[$key]->etat_execution = $etat_execution;

                        $list_projets_statistiques[] = $action->intitule;
                        $list_projets_composantes_statistiques[] = $nombre_composante;
                        $list_pourcentages_execution[] = $pourcentage_execution;
    
                }
            
        }


        if($request->ajax()){

            return response()->json(
                compact("list_projets_statistiques","list_pourcentages_execution", "list_projets_composantes_statistiques","id_obj_specifique")
            );
        }
        else
        {

            return view("admin.detail-statistique.detail-list-actions-obj",
                compact("id_projet", "id_accord","accord_cooperation", "list_actions_obj_projets","objectif_specifique","list_pourcentages_execution", "projet", "list_projets_statistiques","list_projets_composantes_statistiques","id_obj_specifique"));
        }

    }





    /** 
     * Detail des activités
     */
    
    function detailActivitesActionsObjectifSpecifiqueProjetAccord(Request $request)
    {
        
        if (!Auth::user()->hasPermission("activites","read")){

            abort(403);
        }


        $id_obj_specifique = $request->id_obj_specifique;
        $id_projet = $request->id_projet;
        $id_accord = $request->id_accord;
        $id_action = $request->id_action;
        
        $accord_cooperation = AccordCooperation::find($id_accord);

        $projet = Projet::find($id_projet);
        $objectif_specifique = ObjectifSpecifique::find($id_obj_specifique);
        $action = ActionProjet::find($id_action);

        
        $list_activites_obj_projets = [];

        $list_projets_statistiques = [];
        $list_projets_composantes_statistiques = [];
        $list_pourcentages_execution = [];


        if($accord_cooperation && !$projet && !$objectif_specifique && !$action){

            
            $list_activites_obj_projets = DB::table('activite_relatives_actions')
            ->join("actions_obj_specifiques", "activite_relatives_actions.actions_obj_specifique_id", "=", "actions_obj_specifiques.id")
            ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
            ->join("projets", "projets.id", "=", "objectif_specifiques.projet_id")
            ->where("accord_cooperation_id", $accord_cooperation->id)
            ->select("activite_relatives_actions.*")
            ->get();

            
        }
        elseif($projet && !$objectif_specifique && !$action){

            
            $list_activites_obj_projets = DB::table('activite_relatives_actions')
            ->join("actions_obj_specifiques", "activite_relatives_actions.actions_obj_specifique_id", "=", "actions_obj_specifiques.id")
            ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
            ->join("projets", "projets.id", "=", "objectif_specifiques.projet_id")
            ->where("projet_id", $projet->id)
            ->select("activite_relatives_actions.*")
            ->get();

            
        }
        
        elseif ($objectif_specifique && !$action) {

            $list_activites_obj_projets = DB::table('activite_relatives_actions')
            ->join("actions_obj_specifiques", "activite_relatives_actions.actions_obj_specifique_id", "=", "actions_obj_specifiques.id")
            ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
            ->where("objectif_specifiques.id", $objectif_specifique->id)
            ->select("activite_relatives_actions.*")
            ->get();
        }
        else
        {
            
            $list_activites_obj_projets = $action->listeActivites()->get();
        }
    


        

        foreach ($list_activites_obj_projets as $key => $activite) {

                $nombre_composante=0;

                if($activite){

    
                            $count_taches = DB::table('tache_activites')
                            ->join("activite_relatives_actions", "activite_relatives_actions.id", "=", "tache_activites.activite_obj_spec_id")
                                ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
                                ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
                                ->join("projets", "projets.id", "=", "objectif_specifiques.projet_id")
                                ->where("activite_relatives_actions.id", $activite->id)
                            ->count();

                                $pourcentage_execution = DB::table('tache_activites')
                                ->join("activite_relatives_actions", "activite_relatives_actions.id", "=", "tache_activites.activite_obj_spec_id")
                                ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
                                
                                ->where("activite_relatives_actions.id", $activite->id)
                                ->avg("pourcentage_execution");

                        
                        $list_activites_obj_projets[$key]->count_taches = $count_taches;
                        $nombre_composante+=$count_taches;
                        

                        $etat_execution = $pourcentage_execution < 100 ? "En cours " : "Terminé";
                        
                        $list_activites_obj_projets[$key]->pourcentage_execution =  round($pourcentage_execution, 2);;
                        $list_activites_obj_projets[$key]->etat_execution = $etat_execution;

                        $list_projets_statistiques[] = $activite->intitule;
                        $list_projets_composantes_statistiques[] = $nombre_composante;
                        $list_pourcentages_execution[] = $pourcentage_execution;
    
                }
            
        }


        if($request->ajax()){

            return response()->json(
                compact("list_projets_statistiques","list_pourcentages_execution", "list_projets_composantes_statistiques","id_obj_specifique")
            );
        }
        else
        {

            return view("admin.detail-statistique.detail-list-activites",
                compact("id_projet", "accord_cooperation", "id_accord", "id_action", "list_activites_obj_projets","objectif_specifique","list_pourcentages_execution", "projet", "list_projets_statistiques","list_projets_composantes_statistiques","id_obj_specifique","action"));
        }

    }



    /** 
     * Detail des tâches
     */
    
    function detailTachesActivitesActionsObjectifSpecifiqueProjetAccord(Request $request)
    {
        
        if (!Auth::user()->hasPermission("tache","read")){

            abort(403);
        }


        $id_obj_specifique = $request->id_obj_specifique;
        $id_projet = $request->id_projet;
        $id_accord = $request->id_accord;
        $id_action = $request->id_action;
        $id_activite= $request->id_activite;
        
        $accord_cooperation = AccordCooperation::find($id_accord);

        $projet = Projet::find($id_projet);
        $objectif_specifique = ObjectifSpecifique::find($id_obj_specifique);
        $action = ActionProjet::find($id_action);
        $activite = ActiviteActionProjet::find($id_activite);

        
        $list_taches_obj_projets = [];

        $list_projets_statistiques = [];
        $list_projets_composantes_statistiques = [];
        $list_pourcentages_execution = [];


        if($accord_cooperation && !$projet && !$objectif_specifique && !$action && !$activite){

            
            $list_taches_obj_projets = DB::table('tache_activites')
            ->join("activite_relatives_actions", "tache_activites.activite_obj_spec_id", "=", "activite_relatives_actions.id")
            ->join("actions_obj_specifiques", "activite_relatives_actions.actions_obj_specifique_id", "=", "actions_obj_specifiques.id")
            ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
            ->join("projets", "projets.id", "=", "objectif_specifiques.projet_id")
            ->where("accord_cooperation_id", $accord_cooperation->id)
            ->select("tache_activites.*")
            ->get();
            
            
        }
        elseif($projet && !$objectif_specifique && !$action && !$activite){

            
            $list_taches_obj_projets = DB::table('tache_activites')
            ->join("activite_relatives_actions", "tache_activites.activite_obj_spec_id", "=", "activite_relatives_actions.id")
            ->join("actions_obj_specifiques", "activite_relatives_actions.actions_obj_specifique_id", "=", "actions_obj_specifiques.id")
            ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
            ->join("projets", "projets.id", "=", "objectif_specifiques.projet_id")
            ->where("projet_id", $projet->id)
            ->select("tache_activites.*")
            ->get();
            
            
        }
        elseif ($objectif_specifique && !$action && !$activite)  {
                
                $list_taches_obj_projets = DB::table('tache_activites')
                ->join("activite_relatives_actions", "tache_activites.activite_obj_spec_id", "=", "activite_relatives_actions.id")
            ->join("actions_obj_specifiques", "activite_relatives_actions.actions_obj_specifique_id", "=", "actions_obj_specifiques.id")
            ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
            ->where("objectif_specifiques.id", $objectif_specifique->id)
            ->select("tache_activites.*")
            ->get();
        }
        elseif ($action && !$activite)  {
                
            $list_taches_obj_projets = DB::table('tache_activites')
            ->join("activite_relatives_actions", "tache_activites.activite_obj_spec_id", "=", "activite_relatives_actions.id")
            ->join("actions_obj_specifiques", "activite_relatives_actions.actions_obj_specifique_id", "=", "actions_obj_specifiques.id")
            ->where("actions_obj_specifiques.id", $action->id)
            ->select("tache_activites.*")
            ->get();
    }
        elseif($activite)
        {
            
            $list_taches_obj_projets = $activite->listeTachesAffiliees()->get();
        }
    
    

        if(!empty($list_taches_obj_projets)){


            foreach ($list_taches_obj_projets as $key => $tache) {
    
                    $nombre_composante=0;
    
                    if($tache){
    
    
                        $pourcentage_execution = DB::table('tache_activites')
                        ->join("activite_relatives_actions", "activite_relatives_actions.id", "=", "tache_activites.activite_obj_spec_id")
                        ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
                        
                        ->where("tache_activites.id", $tache->id)
                        ->avg("pourcentage_execution");
    
    
                        // $etat_execution = $pourcentage_execution < 100 ? "En cours " : "Terminé";
                        
                        $list_taches_obj_projets[$key]->pourcentage_execution =  round($pourcentage_execution, 2);;
                        // $list_taches_obj_projets[$key]->etat_execution = $etat_execution;
    
                        $list_projets_statistiques[] = $tache->intitule;
                        $list_projets_composantes_statistiques[] = $nombre_composante;
                        $list_pourcentages_execution[] = $pourcentage_execution;
        
                    }
                
            }
        }



        if($request->ajax()){

            return response()->json(
                compact("list_projets_statistiques","list_pourcentages_execution", "list_projets_composantes_statistiques","id_obj_specifique")
            );
        }
        else
        {

            return view("admin.detail-statistique.detail-list-taches",
                compact("id_projet",  "id_accord","accord_cooperation", "id_action", "list_taches_obj_projets","objectif_specifique", "activite","list_pourcentages_execution", "projet", "list_projets_statistiques","list_projets_composantes_statistiques","id_obj_specifique","action"));
        }

    }
}
