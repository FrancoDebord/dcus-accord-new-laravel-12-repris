<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\EnregistrerProjetRequest;
use App\Http\Requests\ModifierProjetRequest;
use App\Models\AccordCooperation;
use App\Models\ArrimageOdd;
use App\Models\ArrimagePnd;
use App\Models\Arrondissement;
use App\Models\Axe;
use App\Models\Commune;
use App\Models\Departement;
use App\Models\ObjectifPlanStrategiqueStructure;
use App\Models\ObjectifSpecifique;
use App\Models\OrganeTutelle;
use App\Models\Pays;
use App\Models\Pilier;
use App\Models\Projet;
use App\Models\RepartitionCoutProjet;
use App\Models\ResultatAttendu;
use App\Models\SecteurActiviteProjet;
use App\Models\Village;
use App\Models\ZoneInterventionProjet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\Foreach_;

class ProjetController extends Controller
{

    function __construct()
    {
        $this->middleware("auth");
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {


        if (!Auth::user()->isAuthorized("admin", "read")) {

            abort(403);
        }

        $list_projets_accord = [];

        // APPLICATION DES RESTRICTIONS DE PORTEE DE VUE SI L'UTILISATEUR A UNE PORTEE LIMITEE A SON UNIVERSITE

        // if(Auth::user()->portee_vue == "universite" && Auth::user()->universite_id != 0){

        if (Auth::user()->universite_id != 0) {


            if (!empty(Auth::user()->structure_affiliee_id)) { //si des structures affiliées ont été renseignées pour lui


                // $list_projets_accord = Projet::with(
                //     [
                //         'accordConcerne', "pilier", "axe", "secteurActiviteProjet", "organeTutelle", "arrimageOdd", "arrimagePnd", "objectifPlanStrategiqueStructure"
                //     ]
                // )
                // ->join("accord_cooperations","projets.accord_cooperation_id","=","accord_cooperations.id")
                // ->whereIn("accord_cooperations.etablissement_partenaire_beninois",explode(",",Auth::user()->structure_affiliee_id))
                // ->get();


                $requete1 = Projet::with(
                    [
                        'accordConcerne', "pilier", "axe", "secteurActiviteProjet", "organeTutelle", "arrimageOdd", "arrimagePnd", "objectifPlanStrategiqueStructure"
                    ]
                )
                    ->join("accord_cooperations", "projets.accord_cooperation_id", "=", "accord_cooperations.id")
                    ->whereIn("accord_cooperations.etablissement_partenaire_beninois", explode(",", Auth::user()->structure_affiliee_id))
                    ->select("projets.*");


                $requete2 = Projet::with(
                    [
                        'accordConcerne', "pilier", "axe", "secteurActiviteProjet", "organeTutelle", "arrimageOdd", "arrimagePnd", "objectifPlanStrategiqueStructure"
                    ]
                )
                    ->join("accord_cooperations", "projets.accord_cooperation_id", "=", "accord_cooperations.id")
                    ->join("accord_cooperation_partenaire_relationships", "accord_cooperation_partenaire_relationships.accord_cooperation_id", "=", "accord_cooperations.id")
                    ->join("etabl_cibles_accords", "etabl_cibles_accords.accord_cooperation_id", "=", "accord_cooperations.id")
                    ->whereIn("accord_cooperation_partenaire_relationships.partenaire_id", explode(",", Auth::user()->universite_id))
                    ->where("etabl_cibles_accords.structure_affiliee_partenaire_id", 0)
                    ->orWhereIn("etabl_cibles_accords.structure_affiliee_partenaire_id", explode(",", Auth::user()->structure_affiliee_id))
                    ->select("projets.*");



                $list_projets_accord = $requete1->union($requete2)->get();
            } else {

                $requete1 = Projet::with(
                    [
                        'accordConcerne', "pilier", "axe", "secteurActiviteProjet", "organeTutelle", "arrimageOdd", "arrimagePnd", "objectifPlanStrategiqueStructure"
                    ]
                )
                    ->join("accord_cooperations", "projets.accord_cooperation_id", "=", "accord_cooperations.id")
                    ->whereIn("accord_cooperations.partenaire_beninois_id", explode(",", Auth::user()->universite_id))
                    ->select("projets.*");



                $requete2 = Projet::with(
                    [
                        'accordConcerne', "pilier", "axe", "secteurActiviteProjet", "organeTutelle", "arrimageOdd", "arrimagePnd", "objectifPlanStrategiqueStructure"
                    ]
                )
                    ->join("accord_cooperations", "projets.accord_cooperation_id", "=", "accord_cooperations.id")
                    ->join("accord_cooperation_partenaire_relationships", "accord_cooperation_partenaire_relationships.accord_cooperation_id", "=", "accord_cooperations.id")
                    ->whereIn("accord_cooperation_partenaire_relationships.partenaire_id", explode(",", Auth::user()->universite_id))
                    ->select("projets.*");



                $list_projets_accord = $requete1->union($requete2)->get();
            }
        } else {
            $list_projets_accord = Projet::with(
                [
                    'accordConcerne', "pilier", "axe", "secteurActiviteProjet", "organeTutelle", "arrimageOdd", "arrimagePnd", "objectifPlanStrategiqueStructure"
                ]
            )->get();
        }




        return view("admin.projet.index-projet", compact("list_projets_accord"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        if (!Auth::user()->isAuthorized("projet", "create")) {

            abort(403);
        }


        $projet = new Projet();

        $list_piliers = Pilier::where("active", "oui")->get();
        $list_axes = Axe::where("active", "oui")->get();
        $list_secteurs_activite = SecteurActiviteProjet::where("active", "oui")->get();

        $list_organes = OrganeTutelle::where("active", "oui")->get();

        $list_objectifs_odd = ArrimageOdd::where("active", "oui")->get();
        $list_arrimages_pnd = ArrimagePnd::where("active", "oui")->get();


        /**
         * ######################### SELECTION DES ACCORDS DE COOPERATION CONCERNES
         */
        $list_accords_cooperation = [];

        if (Auth::user()->universite_id != 0) {


            if (!empty(Auth::user()->structure_affiliee_id)) { //si des structures affiliées ont été renseignées pour lui



                //cete requête selectionne tous les accords de coopération où ces établissements Auth::user()->structure_affiliee_id sont des établissements initiateurs
                $requete1 = AccordCooperation::whereIn("etablissement_partenaire_beninois", explode(",", Auth::user()->structure_affiliee_id))
                    ->orderBy("date_signature", "asc");


                //Dans la requete 2, je sélectionne tous les accords de coopération où l'université $request_partenaire_id est partenaire et où 
                // $request_structure_affiliee_id est une structure bénéficiaire
                $requete2 = AccordCooperation::join("accord_cooperation_partenaire_relationships", "accord_cooperation_partenaire_relationships.accord_cooperation_id", "=", "accord_cooperations.id")
                    ->join("etabl_cibles_accords", "etabl_cibles_accords.accord_cooperation_id", "=", "accord_cooperations.id")
                    ->whereIn("accord_cooperation_partenaire_relationships.partenaire_id", explode(",", Auth::user()->universite_id))
                    ->where("etabl_cibles_accords.structure_affiliee_partenaire_id", 0)
                    ->orWhereIn("etabl_cibles_accords.structure_affiliee_partenaire_id", explode(",", Auth::user()->structure_affiliee_id))
                    ->select("accord_cooperations.*")
                    ->orderBy("accord_cooperations.date_signature", "asc");



                // Ici, nous faisons l'union des deux requêtes
                $list_accords_cooperation = $requete1->union($requete2)->get();
            } else { //on n'a pas spécifié de structures affiliées pour l'utilisateur

                $requete1 = AccordCooperation::whereIn("partenaire_beninois_id", explode(",", Auth::user()->universite_id))
                    ->orderBy("date_signature", "asc");

                //Dans la requete 2, je sélectionne tous les accords de coopération où l'université $request_partenaire_id est partenaire 

                $requete2 = AccordCooperation::join("accord_cooperation_partenaire_relationships", "accord_cooperation_partenaire_relationships.accord_cooperation_id", "=", "accord_cooperations.id")
                    ->whereIn("accord_cooperation_partenaire_relationships.partenaire_id", explode(",", Auth::user()->universite_id))
                    ->select("accord_cooperations.*")
                    ->orderBy("accord_cooperations.date_signature", "asc");

                // Ici, nous faisons l'union des deux requêtes
                $list_accords_cooperation = $requete1->union($requete2)->get();
            }
        } //si Universite non renseignée
        else {
            $list_accords_cooperation = AccordCooperation::orderBy("date_signature", "asc")
                ->get();
        }


        /**
         * ########################################################################## FIN SELECTION
         */

        $list_objectifs_plan_strategique = ObjectifPlanStrategiqueStructure::all();

        $list_departements = Departement::all();

        $list_communes_departements = Departement::with(
            "communes"
        )->get();


        $list_arrondissements_commune = Commune::with("arrondissements")->get();

        $list_villages_arrondissement = Arrondissement::with("villages")->get();


        return view("admin.projet.create-projet", compact("list_villages_arrondissement", "list_arrondissements_commune", "list_communes_departements", "list_departements", "list_objectifs_plan_strategique", "list_objectifs_odd", "list_arrimages_pnd", "projet", "list_piliers", "list_axes", "list_secteurs_activite", "list_organes", "list_accords_cooperation"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EnregistrerProjetRequest $request)
    {

        if (!Auth::user()->isAuthorized("projet", "create")) {

            abort(403);
        }


        $donnees_projets = $request->all();

        $donnees_projets["partenaires_impliques"] = implode(',',$request->partenaires_impliques??[]);
        $projet =  Projet::create($donnees_projets);


        if ($projet) {

            //si projet est bien enregistré


            $pays = $request->pays;
            $departements = $request->departements;
            $communes = $request->communes;
            $arrondissements = $request->arrondissements;
            $villages = $request->villages;


            //enregistrement des zones d'intervention : pays
            if (!empty($pays)) {

                foreach ($pays as $key => $pays_id) {

                    $zone_intervention = new ZoneInterventionProjet();

                    $zone_intervention->projet_id = $projet->id;
                    $zone_intervention->zone_id = $pays_id;
                    $zone_intervention->intitule_zone = "pays";

                    $zone_intervention->save();
                }
            }
            //enregistrement des zones d'intervention
            if (!empty($departements)) {

                foreach ($departements as $key => $departement_id) {

                    $zone_intervention = new ZoneInterventionProjet();

                    $zone_intervention->projet_id = $projet->id;
                    $zone_intervention->zone_id = $departement_id;
                    $zone_intervention->intitule_zone = "departements";

                    $zone_intervention->save();
                }
            }

            //enregistrement des zones d'intervention : commune
            if (!empty($communes)) {

                foreach ($communes as $key => $commune_id) {

                    $zone_intervention = new ZoneInterventionProjet();

                    $zone_intervention->projet_id = $projet->id;
                    $zone_intervention->zone_id = $commune_id;
                    $zone_intervention->intitule_zone = "communes";

                    $zone_intervention->save();
                }
            }


            //enregistrement des zones d'intervention : arrondissement
            if (!empty($arrondissements)) {

                foreach ($arrondissements as $key => $arrondissement_id) {

                    $zone_intervention = new ZoneInterventionProjet();

                    $zone_intervention->projet_id = $projet->id;
                    $zone_intervention->zone_id = $arrondissement_id;
                    $zone_intervention->intitule_zone = "arrondissements";

                    $zone_intervention->save();
                }
            }

            //enregistrement des zones d'intervention : village
            if (!empty($villages)) {

                foreach ($villages as $key => $village_id) {

                    $zone_intervention = new ZoneInterventionProjet();

                    $zone_intervention->projet_id = $projet->id;
                    $zone_intervention->zone_id = $village_id;
                    $zone_intervention->intitule_zone = "villages";

                    $zone_intervention->save();
                }
            }



            //enregistrement des objectifs spécifiques
            $list_objectifs_specifiques = session()->get("list_objectifs_specifiques");


            foreach ($list_objectifs_specifiques as $key => $objectif) {

                $objectif_specifique = new ObjectifSpecifique();

                $objectif_specifique->intitule = $objectif;
                $objectif_specifique->projet_id = $projet->id;

                $objectif_specifique->save();
            }



            //enregistrement des résultats attendus
            $list_resultats_attendus = session()->get("list_resultats_attendus");


            foreach ($list_resultats_attendus as $key => $resultat) {

                $resultat_attendu = new ResultatAttendu();

                $resultat_attendu->intitule = $resultat;
                $resultat_attendu->projet_id = $projet->id;

                $resultat_attendu->save();
            }


            //enregistrement de la répartition des couts

            $list_partenaires_accord = $request->partenaires;
            $parts_des_partenaires = $request->parts;

            $partenaire_beninois = $request->partenaire_beninois_accord;
            $part_partenaire_beninois = $request->part_partenaire_beninois;

            $besoin_financement = $request->besoin_financement;
            $part_besoin_en_financement = $request->part_besoin_en_financement;

            //part beninois
            if ($partenaire_beninois != null) {

                $repartition_cout = new RepartitionCoutProjet();

                $repartition_cout->rubrique = "Part de l'institution (Bénin) ";
                $repartition_cout->valeur = $part_partenaire_beninois ?? 0;
                $repartition_cout->partenaire_id = $partenaire_beninois;
                $repartition_cout->projet_id = $projet->id;
                $repartition_cout->save();
            }


            //part des autres partenaires
            if ($list_partenaires_accord != null) {

                for ($i = 0; $i < count($list_partenaires_accord); ++$i) {


                    $repartition_cout = new RepartitionCoutProjet();

                    $repartition_cout->rubrique = "Part du partenaire " . ($i + 1);
                    $repartition_cout->valeur = $parts_des_partenaires[$i] ?? 0;
                    $repartition_cout->partenaire_id = $list_partenaires_accord[$i];
                    $repartition_cout->projet_id = $projet->id;
                    $repartition_cout->save();
                }
            }


            //part du besoin en financement
            if ($besoin_financement != null) {

                $repartition_cout = new RepartitionCoutProjet();

                $repartition_cout->rubrique = $besoin_financement;
                $repartition_cout->valeur = $part_besoin_en_financement ?? 0;
                $repartition_cout->partenaire_id = 0;
                $repartition_cout->projet_id = $projet->id;
                $repartition_cout->save();
            }
        } else {


            return redirect()->route("projet.create")->with([
                "message" => "Le Projet n'a pu être enregistré..."
            ])
                ->withInput();
        }



        session()->forget("list_objectifs_specifiques");
        session()->forget("accord_cooperation_id");
        session()->forget("list_resultats_attendus");

        session()->forget("list_partenaires_accord_repartition_couts");
        session()->forget("parts_partenaires");

        session()->forget("partenaire_beninois_accord");
        session()->forget("part_partenaire_beninois");
        session()->forget("part_besoin_en_financement");


        return redirect()->route("projet.create")->with([
            "message" => "Le Projet est bien enregistré... <br> Vous pouvez voir sur <a href='" . route("projet.show", $projet->id) . "'>" . route("projet.show", $projet->id) . "</a>"
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        if (!Auth::user()->isAuthorized("projet", "read")) {

            abort(403);
        }


        $projet = Projet::with([
            'accordConcerne', "pilier", "axe", "secteurActiviteProjet", "organeTutelle", "arrimageOdd", "arrimagePnd", "objectifPlanStrategiqueStructure"
        ])
            ->find($id);

        //zones d'intervention

        $zone_pays = ZoneInterventionProjet::where("projet_id", $id)
            ->where("intitule_zone", "pays")
            ->get();

        $tab_id_pays = [];

        foreach ($zone_pays as $key => $zone_intervention) {

            $tab_id_pays[] = $zone_intervention->zone_id;
        }

        $zone_departements = ZoneInterventionProjet::where("projet_id", $id)
            ->where("intitule_zone", "departements")
            ->get();


        $tab_id_departements = [];

        foreach ($zone_departements as $key => $zone_intervention) {

            $tab_id_departements[] = $zone_intervention->zone_id;
        }


        $zone_communes = ZoneInterventionProjet::where("projet_id", $id)
            ->where("intitule_zone", "communes")
            ->get();

        $tab_id_communes = [];

        foreach ($zone_communes as $key => $zone_intervention) {

            $tab_id_communes[] = $zone_intervention->zone_id;
        }


        $zone_arrondissements = ZoneInterventionProjet::where("projet_id", $id)
            ->where("intitule_zone", "arrondissements")
            ->get();

        $tab_id_arrondissements = [];

        foreach ($zone_arrondissements as $key => $zone_intervention) {

            $tab_id_arrondissements[] = $zone_intervention->zone_id;
        }


        $zone_villages = ZoneInterventionProjet::where("projet_id", $id)
            ->where("intitule_zone", "villages")
            ->get();


        $tab_id_villages = [];

        foreach ($zone_villages as $key => $zone_intervention) {

            $tab_id_villages[] = $zone_intervention->zone_id;
        }


        $projet->zone_pays_affichage = Pays::whereIn("id", $tab_id_pays)->get();
        $projet->zone_departements_affichage = Departement::whereIn("id", $tab_id_departements)->get();
        $projet->zone_communes_affichage = Commune::whereIn("id", $tab_id_communes)->get();
        $projet->zone_arrondissements_affichage = Arrondissement::whereIn("id", $tab_id_arrondissements)->get();
        $projet->zone_villages_affichage = Village::whereIn("id", $tab_id_villages)->get();


        //liste des objectifs spécifiques
        $list_objectifs_specifiques = ObjectifSpecifique::with([
            "listeActionsObjectifSpecifique",

        ])->where("projet_id", $id)->get();

        $projet->list_objectifs_specifiques =  $list_objectifs_specifiques;

        //liste des résultats attendus
        $list_resultats_attendus = ResultatAttendu::where("projet_id", $id)->get();
        $projet->list_resultats_attendus =  $list_resultats_attendus;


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



        $pourcentage_execution = DB::table('tache_activites')
            ->join("activite_relatives_actions", "activite_relatives_actions.id", "=", "tache_activites.activite_obj_spec_id")
            ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
            ->join("objectif_specifiques", "objectif_specifiques.id", "=", "actions_obj_specifiques.objectif_specifique_id")
            // ->join("objectif_specifiques","objectif_specifiques.id","=","actions_obj_specifiques.objectif_specifique_id")
            ->join("projets", "projets.id", "=", "objectif_specifiques.projet_id")
            ->where("projet_id", $projet->id)
            ->avg("pourcentage_execution");


        $etat_execution = $pourcentage_execution < 100 ? "En cours " : "Terminé";


        $projet->pourcentage_execution = round($pourcentage_execution, 2);
        $projet->etat_execution = $etat_execution;



        return view("admin.projet.show-projet", compact("projet", "count_actions", "count_activites", "count_taches"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!Auth::user()->isAuthorized("projet", "edit")) {

            abort(403);
        }


        $projet = Projet::find($id);

        $list_objectifs_specifiques = ObjectifSpecifique::where("projet_id", $id)->get();

        $tab_list_objectifs_specifiques = [];

        foreach ($list_objectifs_specifiques as $key => $obj) {

            $tab_list_objectifs_specifiques[] = $obj->intitule;
        }

        session()->put("list_objectifs_specifiques", $tab_list_objectifs_specifiques);

        //selection des resultats attendus
        $list_resultats_attendus = ResultatAttendu::where("projet_id", $id)->get();

        $tab_list_resultats_attendus = [];

        foreach ($list_resultats_attendus as $key => $res) {

            $tab_list_resultats_attendus[] = $res->intitule;
        }

        session()->put("list_resultats_attendus", $tab_list_resultats_attendus);


        $list_piliers = Pilier::where("active", "oui")->get();
        $list_axes = Axe::where("active", "oui")->get();
        $list_secteurs_activite = SecteurActiviteProjet::where("active", "oui")->get();

        $list_organes = OrganeTutelle::where("active", "oui")->get();

        $list_objectifs_odd = ArrimageOdd::where("active", "oui")->get();
        $list_arrimages_pnd = ArrimagePnd::where("active", "oui")->get();

        $list_accords_cooperation = AccordCooperation::all();

        $list_objectifs_plan_strategique = ObjectifPlanStrategiqueStructure::all();

        $list_departements = Departement::all();

        $list_communes_departements = Departement::with(
            "communes"
        )->get();


        $list_arrondissements_commune = Commune::with("arrondissements")->get();

        $list_villages_arrondissement = Arrondissement::with("villages")->get();



        //zones d'intervention

        $zone_pays = ZoneInterventionProjet::where("projet_id", $id)
            ->where("intitule_zone", "pays")
            ->get();


        $tab_id_pays = [];

        foreach ($zone_pays as $key => $zone_intervention) {

            $tab_id_pays[] = $zone_intervention->zone_id;
        }

        $zone_departements = ZoneInterventionProjet::where("projet_id", $id)
            ->where("intitule_zone", "departements")
            ->get();


        $tab_id_departements = [];

        foreach ($zone_departements as $key => $zone_intervention) {

            $tab_id_departements[] = $zone_intervention->zone_id;
        }


        $zone_communes = ZoneInterventionProjet::where("projet_id", $id)
            ->where("intitule_zone", "communes")
            ->get();

        $tab_id_communes = [];

        foreach ($zone_communes as $key => $zone_intervention) {

            $tab_id_communes[] = $zone_intervention->zone_id;
        }


        $zone_arrondissements = ZoneInterventionProjet::where("projet_id", $id)
            ->where("intitule_zone", "arrondissements")
            ->get();

        $tab_id_arrondissements = [];

        foreach ($zone_arrondissements as $key => $zone_intervention) {

            $tab_id_arrondissements[] = $zone_intervention->zone_id;
        }




        $zone_villages = ZoneInterventionProjet::where("projet_id", $id)
            ->where("intitule_zone", "villages")
            ->get();


        $tab_id_villages = [];

        foreach ($zone_villages as $key => $zone_intervention) {

            $tab_id_villages[] = $zone_intervention->zone_id;
        }



        $projet->zone_pays = $tab_id_pays;
        $projet->zone_departements = $tab_id_departements;
        $projet->zone_communes = $tab_id_communes;
        $projet->zone_arrondissements = $tab_id_arrondissements;
        $projet->zone_villages = $tab_id_villages;


        //repartition des couts
        $accord_concerne = $projet->accordConcerne()->get()[0];

        $list_partenaires = [];
        $parts_partenaires = [];

        $partenaire_beninois = [];
        $part_partenaire_beninois = 0;
        $part_besoin_en_financement = 0;

        if ($accord_concerne) {

            $list_partenaires = $accord_concerne->partenaires()->get();

            foreach ($list_partenaires as $key => $partenaire) {

                $ancienne_repartition_cout = RepartitionCoutProjet::where("projet_id", $projet->id)
                    ->where("partenaire_id", $partenaire->id)
                    ->get();


                if (count($ancienne_repartition_cout) == 1) {

                    $parts_partenaires[] = $ancienne_repartition_cout[0]->valeur;
                } else {

                    $parts_partenaires[] = 0; //leur part est initialisée à 0
                }
            }

            $partenaire_beninois = $accord_concerne->partenaire_beninois()->get()[0];


            $ancienne_repartition_cout_part_beninois = RepartitionCoutProjet::where("projet_id", $projet->id)
                ->where("partenaire_id", $partenaire_beninois->id)
                ->get();

            if (count($ancienne_repartition_cout_part_beninois) > 0) {

                $part_partenaire_beninois = $ancienne_repartition_cout_part_beninois[0]->valeur;
            }


            //part besoin en financement
            $ancienne_repartition_cout_part_besoin_financement = RepartitionCoutProjet::where("projet_id", $projet->id)
                ->where("partenaire_id", 0)
                ->get();

            if (count($ancienne_repartition_cout_part_besoin_financement) > 0) {

                $part_besoin_en_financement = $ancienne_repartition_cout_part_besoin_financement[0]->valeur;
            }
        }



        session()->put("list_partenaires_accord_repartition_couts", $list_partenaires);
        session()->put("parts_partenaires", $parts_partenaires);

        session()->put("partenaire_beninois_accord", $partenaire_beninois);
        session()->put("part_partenaire_beninois", $part_partenaire_beninois);
        session()->put("part_besoin_en_financement", $part_besoin_en_financement);

        session()->put("accord_cooperation_id", $projet->accord_cooperation_id);


        return view("admin.projet.create-projet", compact("list_villages_arrondissement", "list_arrondissements_commune", "list_communes_departements", "list_departements", "list_objectifs_plan_strategique", "list_objectifs_odd", "list_arrimages_pnd", "projet", "list_piliers", "list_axes", "list_secteurs_activite", "list_organes", "list_accords_cooperation"));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ModifierProjetRequest $request, $id)
    {

        if (!Auth::user()->isAuthorized("projet", "edit")) {

            abort(403);
        }


        $projet = Projet::find($id);


        if ($projet) {

            $projet_save = $projet->update($request->all());

            if ($projet_save) {

                //supprime d'abord les anciennes zones d'intervention enregistrées
                DB::table('zones_intervention_projets')
                    ->where("projet_id", $id)
                    ->delete();


                //si projet est bien enregistré


                $departements = $request->departements;
                $communes = $request->communes;
                $arrondissements = $request->arrondissements;
                $villages = $request->villages;


                //enregistrement des zones d'intervention
                if (!empty($departements)) {

                    foreach ($departements as $key => $departement_id) {

                        $zone_intervention = new ZoneInterventionProjet();

                        $zone_intervention->projet_id = $projet->id;
                        $zone_intervention->zone_id = $departement_id;
                        $zone_intervention->intitule_zone = "departements";

                        $zone_intervention->save();
                    }
                }

                //enregistrement des zones d'intervention : commune
                if (!empty($communes)) {

                    foreach ($communes as $key => $commune_id) {

                        $zone_intervention = new ZoneInterventionProjet();

                        $zone_intervention->projet_id = $projet->id;
                        $zone_intervention->zone_id = $commune_id;
                        $zone_intervention->intitule_zone = "communes";

                        $zone_intervention->save();
                    }
                }


                //enregistrement des zones d'intervention : arrondissement
                if (!empty($arrondissements)) {

                    foreach ($arrondissements as $key => $arrondissement_id) {

                        $zone_intervention = new ZoneInterventionProjet();

                        $zone_intervention->projet_id = $projet->id;
                        $zone_intervention->zone_id = $arrondissement_id;
                        $zone_intervention->intitule_zone = "arrondissements";

                        $zone_intervention->save();
                    }
                }

                //enregistrement des zones d'intervention : village
                if (!empty($villages)) {

                    foreach ($villages as $key => $village_id) {

                        $zone_intervention = new ZoneInterventionProjet();

                        $zone_intervention->projet_id = $projet->id;
                        $zone_intervention->zone_id = $village_id;
                        $zone_intervention->intitule_zone = "villages";

                        $zone_intervention->save();
                    }
                }



                //enregistrement des objectifs spécifiques
                $list_objectifs_specifiques = session()->get("list_objectifs_specifiques");


                if (count($list_objectifs_specifiques) > 0) {

                    DB::table('objectif_specifiques')
                        ->where("projet_id", $id)
                        ->delete();



                    foreach ($list_objectifs_specifiques as $key => $objectif) {


                        $objectif_specifique = new ObjectifSpecifique();

                        $objectif_specifique->intitule = $objectif;
                        $objectif_specifique->projet_id = $projet->id;

                        $objectif_specifique->save();
                    }
                }




                //enregistrement des résultats attendus
                $list_resultats_attendus = session()->get("list_resultats_attendus");


                if (count($list_resultats_attendus) > 0) {

                    DB::table('resultat_attendus')
                        ->where("projet_id", $id)
                        ->delete();



                    foreach ($list_resultats_attendus as $key => $resultat) {


                        $resultat_attendu = new ResultatAttendu();

                        $resultat_attendu->intitule = $resultat;
                        $resultat_attendu->projet_id = $projet->id;

                        $resultat_attendu->save();
                    }
                }


                //enregistrement de la répartition des couts

                DB::table('repartition_couts')
                    ->where("projet_id", $id)
                    ->delete();


                $list_partenaires_accord = $request->partenaires;
                $parts_des_partenaires = $request->parts;

                $partenaire_beninois = $request->partenaire_beninois_accord;
                $part_partenaire_beninois = $request->part_partenaire_beninois;

                $besoin_financement = $request->besoin_financement;
                $part_besoin_en_financement = $request->part_besoin_en_financement;

                //part beninois
                if ($partenaire_beninois != null) {

                    $repartition_cout = new RepartitionCoutProjet();

                    $repartition_cout->rubrique = "Part de l'institution (Bénin) ";
                    $repartition_cout->valeur = $part_partenaire_beninois ?? 0;
                    $repartition_cout->partenaire_id = $partenaire_beninois;
                    $repartition_cout->projet_id = $projet->id;
                    $repartition_cout->save();
                }


                //part des autres partenaires
                if ($list_partenaires_accord != null) {

                    for ($i = 0; $i < count($list_partenaires_accord); ++$i) {


                        $repartition_cout = new RepartitionCoutProjet();

                        $repartition_cout->rubrique = "Part du partenaire " . ($i + 1);
                        $repartition_cout->valeur = $parts_des_partenaires[$i] ?? 0;
                        $repartition_cout->partenaire_id = $list_partenaires_accord[$i];
                        $repartition_cout->projet_id = $projet->id;
                        $repartition_cout->save();
                    }
                }


                //part du besoin en financement
                if ($besoin_financement != null) {

                    $repartition_cout = new RepartitionCoutProjet();

                    $repartition_cout->rubrique = $besoin_financement;
                    $repartition_cout->valeur = $part_besoin_en_financement ?? 0;
                    $repartition_cout->partenaire_id = 0;
                    $repartition_cout->projet_id = $projet->id;
                    $repartition_cout->save();
                }
            } else {


                return redirect()->route("projet.create")->with([
                    "message" => "Le Projet que vous voulez modifier n'existe pas..."
                ])
                    ->withInput();
            }



            session()->forget("list_objectifs_specifiques");
            session()->forget("accord_cooperation_id");
            session()->forget("list_resultats_attendus");
            session()->forget("list_partenaires_accord_repartition_couts");
            session()->forget("parts_partenaires");

            session()->forget("partenaire_beninois_accord");
            session()->forget("part_partenaire_beninois");
            session()->forget("part_besoin_en_financement");


            return redirect()->route("projet.create")->with([
                "message" => "Le Projet est bien modifié..."
            ]);
        } else {
            return redirect()->route("projet.create")->with([
                "message" => "La modification n'a pas marché..."
            ])
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //

    }
    /* public function Ajouterpanier(Request $request){
       $temps=1*60*24*30;

       $ancien_cookie= $request->cookie('panier');

       if($ancien_cookie==null){
            
            $new_cookie= ["bache",'1','5',"5",3];
            $data=[
                $new_cookie
                ];
            $request->cookie('panier',$data,$temps);
        }else{
            $new_cookie= ["carte de visite",'3','300',"5"];
            array_push($ancien_cookie,$new_cookie);
            $request->cookie('panier',$ancien_cookie,$temps);
        }
        
        //Cookie::set('panier',$data,$temps);
    }
   public function Panier(Request $request){
       
        $panier= $request->cookie('panier');//Cookie::get('panier');
    }*/


    public function effacerToutLeFormulaire(Request $request){

        session()->forget("partenaires_accord_projet");
        session()->forget("accord_cooperation_id");
        session()->forget("list_objectifs_specifiques");
        session()->forget("list_resultats_attendus");
        session()->forget("partenaire_beninois_accord");
        session()->forget("part_partenaire_beninois");
        session()->forget("parts_partenaires");
        session()->forget("list_partenaires_accord_repartition_couts");
        session()->forget("part_besoin_en_financement");

        return redirect()->route("projet.create");
    }
}
