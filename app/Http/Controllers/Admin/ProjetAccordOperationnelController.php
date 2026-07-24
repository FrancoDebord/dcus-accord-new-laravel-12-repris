<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\AccordCooperation;
use App\Models\Projet;
use App\Models\StructureAffilieePartenaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProjetAccordOperationnelController extends Controller
{
    //

    function __construct()
    {
        $this->middleware("auth");
    }

    function index(Request $request){

        if (!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $list_accord_cooperation=[];

        // APPLICATION DES RESTRICTIONS DE PORTEE DE VUE SI L'UTILISATEUR A UNE PORTEE LIMITEE A SON UNIVERSITE

        $request_partenaire_id = $request->get("universite_user"); // l'id d'une université particulière sélectionnée par l'utilisateur et disponible dans l'URL
        $request_structure_affiliee_id = $request->get("structure_affiliee_user");// l'id d'une structure d'une université particulière sélectionnée par l'utilisateur et disponible dans l'URL

        if(!empty($request_partenaire_id)){


            if(!empty($request_structure_affiliee_id)){


                // Dans la première requete, nous selectionne uniquement les accords de coopération où $request_structure_affiliee_id est l'établissement initiateur
                $requete1 = AccordCooperation::with([
                    "etablissement_cible_accord_cooperation",
                    "nature_accord",
                    "partenaires",
                    "partenaire_beninois",
                    "etapesAccords"
                ])
                ->where("etablissement_partenaire_beninois", $request_structure_affiliee_id)
                ->orderBy("accord_cooperations.date_signature","asc");
            


                //Dans la requete 2, je sélectionne tous les accords de coopération où l'université $request_partenaire_id est partenaire et où 
                // $request_structure_affiliee_id est une structure bénéficiaire
                $requete2 = AccordCooperation::with([
                    "etablissement_cible_accord_cooperation",
                    "nature_accord",
                    "partenaires",
                    "partenaire_beninois",
                    "etapesAccords"
                ])
                ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
                ->join("etabl_cibles_accords","etabl_cibles_accords.accord_cooperation_id","=","accord_cooperations.id")
                ->whereIn("accord_cooperation_partenaire_relationships.partenaire_id",[$request_partenaire_id])
                ->where("etabl_cibles_accords.structure_affiliee_partenaire_id",0)
                ->orWhereIn("etabl_cibles_accords.structure_affiliee_partenaire_id",[$request_structure_affiliee_id])
                ->select("accord_cooperations.*")
                ->orderBy("accord_cooperations.date_signature","asc");

                // Ici, nous faisons l'union des deux requêtes
                $list_accord_cooperation = $requete1->union($requete2)->get();

            }
            else{


                // Dans cette requête, nous sélectionnons uniquement les accords de coopération où cette université est le partenaire initiateur au Bénin
                $requete1 = AccordCooperation::with([
                    "etablissement_cible_accord_cooperation",
                    "nature_accord",
                    "partenaires",
                    "partenaire_beninois",
                    "etapesAccords"
                ])
                ->where("partenaire_beninois_id", $request_partenaire_id)
                ->orderBy("accord_cooperations.date_signature","asc");


                //Dans la requete 2, je sélectionne tous les accords de coopération où l'université $request_partenaire_id est partenaire et où 
                // les structures qu'on lui a attribuées sont des  bénéficiaires
                $requete2 = AccordCooperation::with([
                    "etablissement_cible_accord_cooperation",
                    "nature_accord",
                    "partenaires",
                    "partenaire_beninois",
                    "etapesAccords"
                ])
                ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
                ->join("etabl_cibles_accords","etabl_cibles_accords.accord_cooperation_id","=","accord_cooperations.id")
                ->whereIn("accord_cooperation_partenaire_relationships.partenaire_id",[$request_partenaire_id]);
               

                if(!empty(Auth::user()->structure_affiliee_id)){

                    $requete2 = $requete2
                    ->where("etabl_cibles_accords.structure_affiliee_partenaire_id",0)
                    ->orWhereIn("etabl_cibles_accords.structure_affiliee_partenaire_id",explode(",",Auth::user()->structure_affiliee_id));
                }
                
                $requete2 = $requete2->select("accord_cooperations.*")
                ->orderBy("accord_cooperations.date_signature","asc");

                // Ici, nous faisons l'union des deux requêtes
                $list_accord_cooperation = $requete1->union($requete2)->get();

            }
        }
        else{ //Si l'université n'est pas dans l'URL

            
            if(!empty($request_structure_affiliee_id)){
                
                $structure_affiliee = StructureAffilieePartenaire::find($request_structure_affiliee_id);


                // Dans la première requete, nous selectionne uniquement les accords de coopération où $request_structure_affiliee_id est l'établissement initiateur
                $requete1 =  AccordCooperation::with([
                    "etablissement_cible_accord_cooperation",
                    "nature_accord",
                    "partenaires",
                    "partenaire_beninois",
                    "etapesAccords"
                ])
                ->where("etablissement_partenaire_beninois", $request_structure_affiliee_id)
                ->orderBy("accord_cooperations.date_signature","asc");
                

                //Dans la requete 2, je sélectionne tous les accords de coopération où l'université $request_partenaire_id est partenaire et où 
                // $request_structure_affiliee_id est une structure bénéficiaire
                $requete2 = AccordCooperation::with([
                    "etablissement_cible_accord_cooperation",
                    "nature_accord",
                    "partenaires",
                    "partenaire_beninois",
                    "etapesAccords"
                ])
                ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
                ->join("etabl_cibles_accords","etabl_cibles_accords.accord_cooperation_id","=","accord_cooperations.id")
                ->whereIn("accord_cooperation_partenaire_relationships.partenaire_id",[$structure_affiliee?$structure_affiliee->partenaire_id:0])
                ->where("etabl_cibles_accords.structure_affiliee_partenaire_id",0)
                ->orWhereIn("etabl_cibles_accords.structure_affiliee_partenaire_id",[$request_structure_affiliee_id])
                ->select("accord_cooperations.*")
                ->orderBy("accord_cooperations.date_signature","asc");

                // Ici, nous faisons l'union des deux requêtes
                $list_accord_cooperation = $requete1->union($requete2)->get();
            }
            else{


                // Si la structure affiliée n'est pas non plus spécifiée dans l'URL, on va garder les paramètres de base; disponibles dans la base de données


                if(Auth::user()->universite_id != 0){

                    
                    if(!empty(Auth::user()->structure_affiliee_id)){ //si des structures affiliées ont été renseignées pour lui
                        
        
                        //cete requête selectionne tous les accords de coopération où ces établissements Auth::user()->structure_affiliee_id sont des établissements initiateurs
                        $requete1 = AccordCooperation::with([
                            "etablissement_cible_accord_cooperation",
                            "nature_accord",
                            "partenaires",
                            "partenaire_beninois",
                            "etapesAccords"
                        ])
                        ->whereIn("etablissement_partenaire_beninois", explode(",",Auth::user()->structure_affiliee_id))
                        ->orderBy("date_signature","asc");


                        //Dans la requete 2, je sélectionne tous les accords de coopération où l'université $request_partenaire_id est partenaire et où 
                        // $request_structure_affiliee_id est une structure bénéficiaire
                        $requete2 = AccordCooperation::with([
                            "etablissement_cible_accord_cooperation",
                            "nature_accord",
                            "partenaires",
                            "partenaire_beninois",
                            "etapesAccords"
                        ])
                        ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
                        ->join("etabl_cibles_accords","etabl_cibles_accords.accord_cooperation_id","=","accord_cooperations.id")
                        ->whereIn("accord_cooperation_partenaire_relationships.partenaire_id",explode(",",Auth::user()->universite_id))
                        ->where("etabl_cibles_accords.structure_affiliee_partenaire_id",0)
                        ->orWhereIn("etabl_cibles_accords.structure_affiliee_partenaire_id",explode(",",Auth::user()->structure_affiliee_id))
                        ->select("accord_cooperations.*")
                        ->orderBy("accord_cooperations.date_signature","asc");

                       

                        // Ici, nous faisons l'union des deux requêtes
                        $list_accord_cooperation = $requete1->union($requete2)->get();

                    }
                    else{ //on n'a pas spécifié de structures affiliées pour l'utilisateur
        
                        $requete1 = AccordCooperation::with([
                            "etablissement_cible_accord_cooperation",
                            "nature_accord",
                            "partenaires",
                            "partenaire_beninois",
                            "etapesAccords"
                        ])
                        ->whereIn("partenaire_beninois_id", explode(",",Auth::user()->universite_id))
                        ->orderBy("date_signature","asc");

                        //Dans la requete 2, je sélectionne tous les accords de coopération où l'université $request_partenaire_id est partenaire 

                        $requete2 = AccordCooperation::with([
                            "etablissement_cible_accord_cooperation",
                            "nature_accord",
                            "partenaires",
                            "partenaire_beninois",
                            "etapesAccords"
                        ])
                        ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
                        ->whereIn("accord_cooperation_partenaire_relationships.partenaire_id",explode(",",Auth::user()->universite_id))
                        ->select("accord_cooperations.*")
                        ->orderBy("accord_cooperations.date_signature","asc");

                        // Ici, nous faisons l'union des deux requêtes
                        $list_accord_cooperation = $requete1->union($requete2)->get();
            
                    }
        
                   
                } //si Universite non renseignée
                else
                {
                    $list_accord_cooperation = AccordCooperation::with([
                        "etablissement_cible_accord_cooperation",
                        "nature_accord",
                        "partenaires",
                        "partenaire_beninois",
                        "etapesAccords"
                    ])
                    ->orderBy("date_signature","asc")
                    ->get();
                }

                
            }

        }

        $accord_cooperation_id = $request->get("accord_cooperation_id");

        $list_projets_associes_accords_operationnels = [];

        if($accord_cooperation_id){

            $list_projets_associes_accords_operationnels = Projet::with(["accordConcerne","pilier","axe",
            "secteurActiviteProjet","organeTutelle", "arrimageOdd","arrimagePnd","objectifPlanStrategiqueStructure","listeObjectifsSpecifiques","listeResultatsAttendus"])
            ->where("accord_cooperation_id",$accord_cooperation_id)
            ->get();


            foreach ($list_projets_associes_accords_operationnels??[] as $key => $projet) {
               
                $pourcentage_execution = DB::table('tache_activites')
                ->join("activite_relatives_actions", "activite_relatives_actions.id", "=", "tache_activites.activite_obj_spec_id")
                ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
                ->join("objectif_specifiques", "objectif_specifiques.id", "=", "actions_obj_specifiques.objectif_specifique_id")
                // ->join("objectif_specifiques","objectif_specifiques.id","=","actions_obj_specifiques.objectif_specifique_id")
                ->join("projets", "projets.id", "=", "objectif_specifiques.projet_id")
                ->where("projet_id", $projet->id)
                ->avg("pourcentage_execution");
    
    
            $etat_execution = $pourcentage_execution < 100 ? "En cours " : "Terminé";
    
    
            $list_projets_associes_accords_operationnels[$key]->pourcentage_execution = round($pourcentage_execution, 2);
            $list_projets_associes_accords_operationnels[$key]->etat_execution = $etat_execution;


            $count_actions = DB::table('actions_obj_specifiques')
            ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
            ->join("projets", "objectif_specifiques.projet_id", "=", "projets.id")
            ->where("projets.id", $projet->id)
            ->count();

        $count_activites = DB::table('activite_relatives_actions')
            ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
            ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
            ->join("projets", "objectif_specifiques.projet_id", "=", "projets.id")
            ->where("projets.id", $projet->id)
            ->count();

        $count_taches = DB::table('tache_activites')
            ->join("activite_relatives_actions", "activite_relatives_actions.id", "=", "tache_activites.activite_obj_spec_id")
            ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
            ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
            ->join("projets", "objectif_specifiques.projet_id", "=", "projets.id")
            ->where("projets.id", $projet->id)
            ->count();

            $list_projets_associes_accords_operationnels[$key]->count_actions = $count_actions;
            $list_projets_associes_accords_operationnels[$key]->count_activites = $count_activites;
            $list_projets_associes_accords_operationnels[$key]->count_taches = $count_taches;

            }
            session()->put("list_projets_associes_accords_operationnels",$list_projets_associes_accords_operationnels);
        }

        return view("admin.projets-accords-operationnels.index-projets-accords-operationnels", compact("list_accord_cooperation"));

    }
}
