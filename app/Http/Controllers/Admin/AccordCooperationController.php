<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\EnregistrerAccordCooperationRequest;
use App\Http\Requests\ModifierAccordCooperationRequest;
use App\Models\AccordCadre;
use App\Models\AccordCooperation;
use App\Models\AccordCooperationPartenaireRelationship;
use App\Models\ActiviteHorsProjet;
use App\DirecteurThese;
use App\Models\EtablissementCibleAccordCooperation;
use App\Models\EtapeAccord;
use App\EtudiantThese;
use App\Models\NatureAccord;
use App\Models\Partenaire;
use App\Models\PivotAccordEtape;
use App\Models\PivotAccordNatureAccord;
use App\Models\Projet;
use App\Models\StructureAffilieePartenaire;
use Database\Seeders\ActiviteHorsProjetSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request as FacadesRequest;
use Illuminate\Support\Str;

class AccordCooperationController extends Controller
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

        set_time_limit(0);

        $list_accord_cooperation = [];

        // APPLICATION DES RESTRICTIONS DE PORTEE DE VUE SI L'UTILISATEUR A UNE PORTEE LIMITEE A SON UNIVERSITE

        $request_partenaire_id = FacadesRequest::get("universite_user") ?? Auth::user()->universite_id; // l'id d'une université particulière sélectionnée par l'utilisateur et disponible dans l'URL
        $request_structure_affiliee_id = FacadesRequest::get("structure_affiliee_user") ?? Auth::user()->structure_affiliee_id; // l'id d'une structure d'une université particulière sélectionnée par l'utilisateur et disponible dans l'URL

        if (!empty($request_partenaire_id)) {


            if (!empty($request_structure_affiliee_id)) {


                // Dans la première requete, nous selectionne uniquement les accords de coopération où $request_structure_affiliee_id est l'établissement initiateur
                $requete1 = AccordCooperation::with([
                    "etablissement_cible_accord_cooperation",
                    "nature_accord",
                    "partenaires",
                    "partenaire_beninois",
                    "etapesAccords"
                ])
                    ->where("etablissement_partenaire_beninois", $request_structure_affiliee_id)
                    ->orderBy("accord_cooperations.date_signature", "asc");



                //Dans la requete 2, je sélectionne tous les accords de coopération où l'université $request_partenaire_id est partenaire et où 
                // $request_structure_affiliee_id est une structure bénéficiaire
                $requete2 = AccordCooperation::with([
                    "etablissement_cible_accord_cooperation",
                    "nature_accord",
                    "partenaires",
                    "partenaire_beninois",
                    "etapesAccords"
                ])
                    ->join("accord_cooperation_partenaire_relationships", "accord_cooperation_partenaire_relationships.accord_cooperation_id", "=", "accord_cooperations.id")
                    ->join("etabl_cibles_accords", "etabl_cibles_accords.accord_cooperation_id", "=", "accord_cooperations.id")
                    ->whereIn("accord_cooperation_partenaire_relationships.partenaire_id", [$request_partenaire_id])
                    ->where("etabl_cibles_accords.structure_affiliee_partenaire_id", 0)
                    ->orWhereIn("etabl_cibles_accords.structure_affiliee_partenaire_id", [$request_structure_affiliee_id])
                    ->select("accord_cooperations.*")
                    ->orderBy("accord_cooperations.date_signature", "asc");

                // Ici, nous faisons l'union des deux requêtes
                $list_accord_cooperation = $requete1->union($requete2)->get();
            } else {


                // Dans cette requête, nous sélectionnons uniquement les accords de coopération où cette université est le partenaire initiateur au Bénin
                $requete1 = AccordCooperation::with([
                    "etablissement_cible_accord_cooperation",
                    "nature_accord",
                    "partenaires",
                    "partenaire_beninois",
                    "etapesAccords"
                ])
                    ->where("partenaire_beninois_id", $request_partenaire_id)
                    ->orderBy("accord_cooperations.date_signature", "asc");


                //Dans la requete 2, je sélectionne tous les accords de coopération où l'université $request_partenaire_id est partenaire et où 
                // les structures qu'on lui a attribuées sont des  bénéficiaires
                $requete2 = AccordCooperation::with([
                    "etablissement_cible_accord_cooperation",
                    "nature_accord",
                    "partenaires",
                    "partenaire_beninois",
                    "etapesAccords"
                ])
                    ->join("accord_cooperation_partenaire_relationships", "accord_cooperation_partenaire_relationships.accord_cooperation_id", "=", "accord_cooperations.id")
                    ->join("etabl_cibles_accords", "etabl_cibles_accords.accord_cooperation_id", "=", "accord_cooperations.id")
                    ->whereIn("accord_cooperation_partenaire_relationships.partenaire_id", [$request_partenaire_id]);


                if (!empty(Auth::user()->structure_affiliee_id)) {

                    $requete2 = $requete2
                        ->where("etabl_cibles_accords.structure_affiliee_partenaire_id", 0)
                        ->orWhereIn("etabl_cibles_accords.structure_affiliee_partenaire_id", explode(",", Auth::user()->structure_affiliee_id));
                }

                $requete2 = $requete2->select("accord_cooperations.*")
                    ->orderBy("accord_cooperations.date_signature", "asc");

                // Ici, nous faisons l'union des deux requêtes
                $list_accord_cooperation = $requete1->union($requete2)->get();
            }
        } else { //Si l'université n'est pas dans l'URL


            if (!empty($request_structure_affiliee_id)) {

                $structure_affiliee = Partenaire::find($request_structure_affiliee_id);


                // Dans la première requete, nous selectionne uniquement les accords de coopération où $request_structure_affiliee_id est l'établissement initiateur
                $requete1 =  AccordCooperation::with([
                    "etablissement_cible_accord_cooperation",
                    "nature_accord",
                    "partenaires",
                    "partenaire_beninois",
                    "etapesAccords"
                ])
                    ->where("etablissement_partenaire_beninois", $request_structure_affiliee_id)
                    ->orderBy("accord_cooperations.date_signature", "asc");



                //Dans la requete 2, je sélectionne tous les accords de coopération où l'université $request_partenaire_id est partenaire et où 
                // $request_structure_affiliee_id est une structure bénéficiaire
                $requete2 = AccordCooperation::with([
                    "etablissement_cible_accord_cooperation",
                    "nature_accord",
                    "partenaires",
                    "partenaire_beninois",
                    "etapesAccords"
                ])
                    ->join("accord_cooperation_partenaire_relationships", "accord_cooperation_partenaire_relationships.accord_cooperation_id", "=", "accord_cooperations.id")
                    ->join("etabl_cibles_accords", "etabl_cibles_accords.accord_cooperation_id", "=", "accord_cooperations.id")
                    ->whereIn("accord_cooperation_partenaire_relationships.partenaire_id", [$structure_affiliee ? $structure_affiliee->partenaire_id : 0])
                    ->where("etabl_cibles_accords.structure_affiliee_partenaire_id", 0)
                    ->orWhereIn("etabl_cibles_accords.structure_affiliee_partenaire_id", [$request_structure_affiliee_id])
                    ->select("accord_cooperations.*")
                    ->orderBy("accord_cooperations.date_signature", "asc");

                // Ici, nous faisons l'union des deux requêtes
                $list_accord_cooperation = $requete1->union($requete2)->get();
            } else {


                // Si la structure affiliée n'est pas non plus spécifiée dans l'URL, on va garder les paramètres de base; disponibles dans la base de données


                // if(Auth::user()->universite_id != 0){


                //     if(!empty(Auth::user()->structure_affiliee_id)){ //si des structures affiliées ont été renseignées pour lui


                //         //cete requête selectionne tous les accords de coopération où ces établissements Auth::user()->structure_affiliee_id sont des établissements initiateurs
                //         $requete1 = AccordCooperation::with([
                //             "etablissement_cible_accord_cooperation",
                //             "nature_accord",
                //             "partenaires",
                //             "partenaire_beninois",
                //             "etapesAccords"
                //         ])
                //         ->whereIn("etablissement_partenaire_beninois", explode(",",Auth::user()->structure_affiliee_id))
                //         ->orderBy("date_signature","asc");


                //         //Dans la requete 2, je sélectionne tous les accords de coopération où l'université $request_partenaire_id est partenaire et où 
                //         // $request_structure_affiliee_id est une structure bénéficiaire
                //         $requete2 = AccordCooperation::with([
                //             "etablissement_cible_accord_cooperation",
                //             "nature_accord",
                //             "partenaires",
                //             "partenaire_beninois",
                //             "etapesAccords"
                //         ])
                //         ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
                //         ->join("etabl_cibles_accords","etabl_cibles_accords.accord_cooperation_id","=","accord_cooperations.id")
                //         ->whereIn("accord_cooperation_partenaire_relationships.partenaire_id",explode(",",Auth::user()->universite_id))
                //         ->where("etabl_cibles_accords.structure_affiliee_partenaire_id",0)
                //         ->orWhereIn("etabl_cibles_accords.structure_affiliee_partenaire_id",explode(",",Auth::user()->structure_affiliee_id))
                //         ->select("accord_cooperations.*")
                //         ->orderBy("accord_cooperations.date_signature","asc");



                //         // Ici, nous faisons l'union des deux requêtes
                //         $list_accord_cooperation = $requete1->union($requete2)->get();

                //     }
                //     else{ //on n'a pas spécifié de structures affiliées pour l'utilisateur

                //         // $requete1 = AccordCooperation::with([
                //         //     "etablissement_cible_accord_cooperation",
                //         //     "nature_accord",
                //         //     "partenaires",
                //         //     "partenaire_beninois",
                //         //     "etapesAccords"
                //         // ])
                //         // ->whereIn("partenaire_beninois_id", explode(",",Auth::user()->universite_id))
                //         // ->orderBy("date_signature","asc");

                //         //Dans la requete 2, je sélectionne tous les accords de coopération où l'université $request_partenaire_id est partenaire 

                //         // $requete2 = AccordCooperation::with([
                //         //     "etablissement_cible_accord_cooperation",
                //         //     "nature_accord",
                //         //     "partenaires",
                //         //     "partenaire_beninois",
                //         //     "etapesAccords"
                //         // ])
                //         // ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
                //         // ->whereIn("accord_cooperation_partenaire_relationships.partenaire_id",explode(",",Auth::user()->universite_id))
                //         // ->select("accord_cooperations.*")
                //         // ->orderBy("accord_cooperations.date_signature","asc");

                //         // Ici, nous faisons l'union des deux requêtes
                //         // $list_accord_cooperation = $requete1->union($requete2);



                //         //Liste de tous les accords de coopération. On va faire une différence avec la liste d'en haut

                //         $list_accord_cooperation = AccordCooperation::with([
                //             "etablissement_cible_accord_cooperation",
                //             "nature_accord",
                //             "partenaires",
                //             "partenaire_beninois",
                //             "etapesAccords"
                //         ])
                //         ->orderBy("date_signature","asc")
                //         ->get();



                //     }


                // } //si Universite non renseignée
                // else
                // {
                //     $list_accord_cooperation = AccordCooperation::with([
                //         "etablissement_cible_accord_cooperation",
                //         "nature_accord",
                //         "partenaires",
                //         "partenaire_beninois",
                //         "etapesAccords"
                //     ])
                //     ->orderBy("date_signature","asc")
                //     ->get();
                // }


                $list_accord_cooperation = AccordCooperation::with([
                    "etablissement_cible_accord_cooperation",
                    "nature_accord",
                    "partenaires",
                    "partenaire_beninois",
                    "etapesAccords"
                ])
                    ->orderBy("date_signature", "asc")
                    ->get();
            }
        }

        
        foreach ($list_accord_cooperation as $key => $accord) {
            
         
            $list_etabl_cibles_extras = EtablissementCibleAccordCooperation::where("structure_affiliee_partenaire_id", 0)
                // ->orWhere("structure_affiliee_partenaire_id",0)
                ->where("accord_cooperation_id", $accord->id)
                ->get();



            foreach ($list_etabl_cibles_extras as $key2 => $etabl_cibl) {

                $structure_affiliee = new StructureAffilieePartenaire();

                $partenaire = new Partenaire();

                if ($etabl_cibl->partenaire_id != 0) {

                    $partenaire = Partenaire::find($etabl_cibl->partenaire_id);
                }

                $structure_affiliee->id = $etabl_cibl->structure_affiliee_partenaire_id;
                $structure_affiliee->partenaire_id = $etabl_cibl->partenaire_id;
                $structure_affiliee->appellation = $etabl_cibl->appellation;
                $structure_affiliee->pivot = $etabl_cibl;

                $structure_affiliee->partenaireAffilie()->associate($partenaire);


                $list_accord_cooperation[$key]->etablissement_cible_accord_cooperation[] = $structure_affiliee;
            }
        }



        // $list_accords_repartition_etapes = AccordCooperation::with("etapesAccords");

        return view("admin.accord-cooperation.index-accord-cooperation", compact("list_accord_cooperation"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {

        if (!Auth::user()->isAuthorized("accord_cooperation", "create")) {

            abort(403);
        }


        $accordCooperation = new AccordCooperation();

        $list_accords_cadres = AccordCooperation::where("nature_accord", "Accord Cadre de Coopération")->get();


        $list_partenaires = []; // par défaut; on tiendra compte des universités couvertes par cet utilisateur
        $list_universites_user = explode(",", Auth::user()->universite_id);

        if (Auth::user()->universite_id != 0) {

            $requete1 = DB::table("partenaires")
                ->join(
                    "pays",
                    "pays.id",
                    "=",
                    "partenaires.pays_id"
                )
                // ->where("nom_pays","Bénin")
                ->whereIn("partenaires.id", explode(",", Auth::user()->universite_id))
                ->select("partenaires.*");

            $requete2 = DB::table("partenaires")
                ->join(
                    "pays",
                    "pays.id",
                    "=",
                    "partenaires.pays_id"
                )
                // ->where("nom_pays","Bénin")
                ->whereIn("partenaires.partenaire_parent", explode(",", Auth::user()->universite_id))
                ->select("partenaires.*");


            $list_partenaires = $requete1->union($requete2)->get();
        } else {

            $list_partenaires = DB::table("partenaires")
                ->join(
                    "pays",
                    "pays.id",
                    "=",
                    "partenaires.pays_id"
                )
                ->where("nom_pays", "Bénin")
                ->select("partenaires.*")
                ->get();
        }

        $list_etablissements_universite = Partenaire::whereIn("partenaire_parent", explode(",", Auth::user()->universite_id))->get();

        session()->put("partenaire_beninois", Auth::user()->universite_id);
        session()->put("etablissement_partenaire_beninois", $list_etablissements_universite);

        // if(Auth::user()->universite_id != 0 && Auth::user()->portee_vue=="universite"){

        // $list_universites_user=explode(",",Auth::user()->universite_id);

        // if(count($list_universites_user) == 1){ //si cet utilisateur ne couvre qu'une seule université

        //     if(empty(Auth::user()->structure_affiliee_id)){ //si on n'a pas attribué spécifiquement certaines structures affiliées à cet utlisateur, alors il peut voir toutes les structures de ce partenaire

        //         $list_etablissements_universite = Partenaire::whereIn("partenaire_parent",explode(",",Auth::user()->universite_id) )
        //     ->get();

        //     }
        //     else{ //on va tenir compte seulement des structures qu'il peut voir


        //         $list_etablissements_universite = Partenaire::whereIn("id",explode(",",Auth::user()->structure_affiliee_id) )
        //         ->get();
        //     }


        // session()->put("partenaire_beninois",Auth::user()->universite_id);
        // session()->put("etablissement_partenaire_beninois",$list_etablissements_universite);
        // }


        //on sélectionne juste les universités que cet utilisateur couvre pour éviter au maximum les erreurs
        //     $list_partenaires = DB::table("partenaires")
        //     ->join(
        //         "pays","pays.id","=","partenaires.pays_id"
        //     )
        //     // ->where("nom_pays","Bénin")
        //     ->whereIn("partenaires.id",explode(",",Auth::user()->universite_id))
        //     ->select("partenaires.*")
        //     ->get();


        // }
        // else
        // {
        //     $list_partenaires = DB::table("partenaires")
        //     ->join(
        //         "pays","pays.id","=","partenaires.pays_id"
        //     )
        //     ->where("nom_pays","Bénin")
        //     ->select("partenaires.*")
        //     ->get();

        // }



        // if(session()->has("list_partenaires_accord_ids")){

        //     $list_ids_partenaires = session()->get("list_partenaires_accord_ids");

        //     $list_etablissements = StructureAffilieePartenaire::with("partenaireAffilie")
        //     ->whereIn("partenaire_id",$list_ids_partenaires)
        //     ->get();

        // }
        // else
        // {
        //     $list_etablissements = StructureAffilieePartenaire::with("partenaireAffilie")->get();
        // }

        $list_natures_accords = NatureAccord::where("active", "oui")
            ->orderBy("level_nature", "asc")->get();


        $all_etapes_accords = EtapeAccord::where("active_use", "oui")
            ->get();

        
        // $directeurs_theses = DirecteurThese::all();
        // $etudiants_theses = EtudiantThese::all();


        return view("admin.accord-cooperation.create-accord-cooperation", compact("list_accords_cadres", "all_etapes_accords", "list_natures_accords", "list_partenaires", "accordCooperation"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EnregistrerAccordCooperationRequest $request)
    {

        if (!Auth::user()->isAuthorized("accord_cooperation", "create")) {

            abort(403);
        }


        if (
            session()->has("list_partenaires_accord_objet")  && count(session()->get("list_partenaires_accord_objet")) > 0
            && session()->has("list_etablissements_accord_objet") && count(session()->get("list_etablissements_accord_objet")) > 0
        ) {


            $full_filename = "";

            if ($request->hasFile("document")) {


                $name = $request->file('document')->getClientOriginalName();

                // $path = $request->file('document')->store('public/files');


                // $fileName = time().'-'.$name.'.'.$request->document->extension();
                $fileName = time() . '-' . Str::slug($request->intitule) . "." . $request->document->extension();

                $dossier = "storage/files/accord_cooperation/";
                $request->document->move($dossier, $fileName);
                $full_filename = $dossier . $fileName;
            }

            $accordCooperation = new AccordCooperation();



            $accordCooperation->intitule = $request->intitule;
            $accordCooperation->slug = $request->slug;
            $accordCooperation->reference_accord = $request->reference_accord;
            $accordCooperation->resume_accord = $request->resume_accord;
            $accordCooperation->nature_accord = $request->nature_accord;
            $accordCooperation->description_complete_accord = $request->description_complete_accord;
            $accordCooperation->partenaire_beninois_id = $request->partenaire_beninois_id;
            $accordCooperation->etablissement_partenaire_beninois = $request->etablissement_partenaire_beninois;
            $accordCooperation->date_premiere_signature_accord = $request->date_premiere_signature_accord;
            $accordCooperation->date_signature = $request->date_premiere_signature_accord;
            $accordCooperation->document = $full_filename;
            $accordCooperation->url_download_accord = $full_filename;
            $accordCooperation->statut_accord = $request->statut_accord;
            $accordCooperation->reference_accord_cadre = $request->reference_accord_cadre;
            $accordCooperation->duree_accord_annee = $request->duree_accord_annee;
            $accordCooperation->categorie_accord = $request->categorie_accord;
            $accordCooperation->domaine = implode(",", $request->domaine);


            $accordCooperation->partenaire_ayant_cree_accord = Auth::user()->universite_id . "," . $request->partenaire_beninois_id; // L'université de l'administrateur ayant créé cet enregistrement d'accord de coopération dans la base de données
            $accordCooperation->user_created = Auth::user()->id; // L'identifiant de l'utilisateur ayant créé l'accord dans la base

            $accord_save =  $accordCooperation->save();


            if ($accord_save == true) {


                //Enregistrement du partenae beninois
                $accord_partenaire = new AccordCooperationPartenaireRelationship();

                $partenaire_b = Partenaire::find($request->partenaire_beninois_id);

                $accord_partenaire->partenaire_id = $request->partenaire_beninois_id;
                $accord_partenaire->accord_cooperation_id = $accordCooperation->id;
                $accord_partenaire->type_partenaire_accord = $partenaire_b->type_partenaire;
                $accord_partenaire->date_signature = $request->date_premiere_signature_accord;
                $accord_partenaire->save();

                //enregistrer les partenaires
                $list_partenaires_accord_objet = [];

                if (session()->has("list_partenaires_accord_objet")) {

                    $list_partenaires_accord_objet = session()->get("list_partenaires_accord_objet");
                    foreach ($list_partenaires_accord_objet as $key => $partenaire_accord) {

                        $accord_partenaire = new AccordCooperationPartenaireRelationship();

                        $accord_partenaire->partenaire_id = $partenaire_accord->id;
                        $accord_partenaire->accord_cooperation_id = $accordCooperation->id;
                        $accord_partenaire->type_partenaire_accord = $partenaire_accord->type_partenaire;
                        $accord_partenaire->date_signature = $partenaire_accord->date_signature;
                        $accord_partenaire->save();

                        //etape de l'accord

                        $pivot_etape = new PivotAccordEtape();
                        $pivot_etape->accord_id = $accordCooperation->id;
                        $pivot_etape->partenaire_id = $partenaire_accord->id;
                        $pivot_etape->etape_accord_id = $partenaire_accord->etape_accord->id;
                        $pivot_etape->info = $partenaire_accord->information_additionnelle;
                        $pivot_etape->save();
                    }

                    session()->forget("list_partenaires_accord_objet");
                    session()->forget("list_partenaires_accord");
                    session()->forget("list_partenaires_accord_ids");
                }


                //enregistrer les etablissements cibles
                $list_etablissements_accord_objet = [];

                if (session()->has("list_etablissements_accord_objet")) {

                    $list_etablissements_accord_objet = session()->get("list_etablissements_accord_objet");

                    foreach ($list_etablissements_accord_objet as $key => $etablissement_cible) {

                        $etablissement_cible_accord = new EtablissementCibleAccordCooperation();

                        $etablissement_cible_accord->partenaire_id = $etablissement_cible->partenaireAffilie->id ?? 0;
                        $etablissement_cible_accord->accord_cooperation_id = $accordCooperation->id;
                        $etablissement_cible_accord->structure_affiliee_partenaire_id = $etablissement_cible->id ?? 0;
                        $etablissement_cible_accord->appellation = $etablissement_cible->appellation;
                        $etablissement_cible_accord->save();
                    }

                    session()->forget("list_etablissements_accord_objet");
                    session()->forget("list_etablissements_cibles_accord");
                    session()->forget("list_etablissements_cibles_accord_ids");
                }


                //enregistrement des natures de l'accord
                // $all_natures_selected = $request->nature_accord_id;

                // foreach ($all_natures_selected as $key => $nature_accord_id) {

                //     $pivot_nature_accord = new PivotAccordNatureAccord();

                //     $pivot_nature_accord->accord_cooperation_id = $accordCooperation->id;
                //     $pivot_nature_accord->nature_accord_id = $nature_accord_id;
                //     $pivot_nature_accord->save();

                // }
            }
        } else {
            $message = "Veuillez donnez les partenaires et/ou les établissements cibles";
            $code_erreur = 1;

            return redirect()->route("accord-cooperation.create")->with([
                "message" =>  $message,
                "code_erreur" => $code_erreur
            ])->withInput();
        }

        return redirect()->route("accord-cooperation.create")->with([
            "message" =>  "Accord de coopération bien enregistré....",
            "code_erreur" => 0
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AccordCooperation  $accordCooperation
     * @return \Illuminate\Http\Response
     */
    public function show(AccordCooperation $accordCooperation)
    {

        if (!Auth::user()->isAuthorized("accord_cooperation", "read")) {

            abort(403);
        }




        $etablissement_partenaire_beninois = $accordCooperation->etablissement_partenaire_beninois;

        $etablissement_initiateur = StructureAffilieePartenaire::find($etablissement_partenaire_beninois);


        $accordCooperation->etablissement_partenaire_beninois = $etablissement_initiateur;


        $partenaire_beninois = $accordCooperation->partenaire_beninois()->get()[0];
        $list_partenaires_signataires = $accordCooperation->partenaires()->get();
        $list_etablissements_cibles = $accordCooperation->etablissement_cible_accord_cooperation()->get();

        $list_etabl_cibles_extras = EtablissementCibleAccordCooperation::where("structure_affiliee_partenaire_id", 0)
            // ->orWhere("structure_affiliee_partenaire_id",0)
            ->where("accord_cooperation_id", $accordCooperation->id)
            ->get();




        foreach ($list_etabl_cibles_extras as $key2 => $etabl_cibl) {

            $structure_affiliee = new StructureAffilieePartenaire();

            $partenaire = new Partenaire();

            if ($etabl_cibl->partenaire_id != 0) {

                $partenaire = Partenaire::find($etabl_cibl->partenaire_id);
            }

            $structure_affiliee->id = $etabl_cibl->structure_affiliee_partenaire_id;
            $structure_affiliee->partenaire_id = $etabl_cibl->partenaire_id;
            $structure_affiliee->appellation = $etabl_cibl->appellation;
            $structure_affiliee->pivot = $etabl_cibl;

            $structure_affiliee->partenaireAffilie()->associate($partenaire);


            $list_etablissements_cibles[] = $structure_affiliee;
        }




        $list_projets_concernes = Projet::with("listeObjectifsSpecifiques")->where("accord_cooperation_id", $accordCooperation->id)->get();
        $activites_hors_projet_concernes = ActiviteHorsProjet::where("accord_cooperation_id", $accordCooperation->id)->get();




        $count_objectifs_specifiques = DB::table('objectif_specifiques')
            ->join("projets", "objectif_specifiques.projet_id", "=", "projets.id")
            ->join("accord_cooperations", "projets.accord_cooperation_id", "=", "accord_cooperations.id")
            ->where("accord_cooperations.id", $accordCooperation->id)
            ->count();

        $count_actions = DB::table('actions_obj_specifiques')
            ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
            ->join("projets", "objectif_specifiques.projet_id", "=", "projets.id")
            ->join("accord_cooperations", "projets.accord_cooperation_id", "=", "accord_cooperations.id")
            ->where("accord_cooperations.id", $accordCooperation->id)
            ->count();

        $count_activites = DB::table('activite_relatives_actions')
            ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
            ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
            ->join("projets", "objectif_specifiques.projet_id", "=", "projets.id")
            ->join("accord_cooperations", "projets.accord_cooperation_id", "=", "accord_cooperations.id")
            ->where("accord_cooperations.id", $accordCooperation->id)
            ->count();

        $count_taches = DB::table('tache_activites')
            ->join("activite_relatives_actions", "activite_relatives_actions.id", "=", "tache_activites.activite_obj_spec_id")
            ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
            ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
            ->join("projets", "objectif_specifiques.projet_id", "=", "projets.id")
            ->join("accord_cooperations", "projets.accord_cooperation_id", "=", "accord_cooperations.id")
            ->where("accord_cooperations.id", $accordCooperation->id)
            ->count();


        $pourcentage_execution = DB::table('tache_activites')
            ->join("activite_relatives_actions", "activite_relatives_actions.id", "=", "tache_activites.activite_obj_spec_id")
            ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
            ->join("objectif_specifiques", "objectif_specifiques.id", "=", "actions_obj_specifiques.objectif_specifique_id")
            // ->join("objectif_specifiques","objectif_specifiques.id","=","actions_obj_specifiques.objectif_specifique_id")
            ->join("projets", "projets.id", "=", "objectif_specifiques.projet_id")
            ->join("accord_cooperations", "accord_cooperations.id", "=", "projets.accord_cooperation_id")
            ->where("accord_cooperation_id", $accordCooperation->id)
            ->avg("pourcentage_execution");


        $etat_execution = $pourcentage_execution < 100 ? "En cours " : "Terminé";


        $accordCooperation->pourcentage_execution = round($pourcentage_execution, 2);
        $accordCooperation->etat_execution = $etat_execution;


        return view(
            "admin.accord-cooperation.show-accord-cooperation",

            compact(
                "partenaire_beninois",
                "list_partenaires_signataires",
                "list_etablissements_cibles",
                "accordCooperation",
                "list_projets_concernes",
                "count_objectifs_specifiques",
                "count_actions",
                "count_activites",
                "count_taches",
                "activites_hors_projet_concernes"

            )
        );
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AccordCooperation  $accordCooperation
     * @return \Illuminate\Http\Response
     */
    public function edit(AccordCooperation $accordCooperation)
    {

        $id_universites_admin = Auth::user()->id_universites_couvertes_array(); //Ici dans un tableau, le ou les Ids des universités que cet administrateur connecté couvre

        $partenaire_ayant_cree_accord = $accordCooperation ? explode(',', $accordCooperation->partenaire_ayant_cree_accord) : []; //Ceci contient l'id ou les IDs des universités que l'administrateur ayant créé cet accord courvrait.

        //Dans cette variable, nous essayons de voir s'il y a au moins un partenaire en commun entre l'administrateur ayant créé l'accord et l'administrateur
        // présentement connecté. Si c'est oui, alors on permet à celui qui est connecté de pouvoir apporter quelques modifications mineures à l'accord comme
        // par exemple, ajout de partenaire, d'établissement cible. Mais il ne pourra pas supprimer l'accord ni un partenaire ni un établissement cible
        $droit_de_modifier_accord = count(array_intersect($partenaire_ayant_cree_accord, $id_universites_admin)) > 0 || empty($partenaire_ayant_cree_accord) || $id_universites_admin == [0];



        if (
            !Auth::user()->isAuthorized("accord_cooperation", "edit") ||
            !(Auth::user()->id == $accordCooperation->user_created || empty($accordCooperation->user_created) || $droit_de_modifier_accord)
        ) {

            abort(403);
        }



        // $list_accords_cadres = AccordCadre::all();
        $list_accords_cadres = AccordCooperation::where("nature_accord", "Accord Cadre de Coopération")->get();


        if ($accordCooperation) {

            $partenaire_beninois = $accordCooperation->partenaire_beninois()->get();

            if (count($partenaire_beninois) > 0) {

                session()->put("partenaire_beninois", $partenaire_beninois[0]->id);
            }


            $list_partenaires_accord_objet = $accordCooperation->partenaires()->get();

            $list_partenaires_accord_objet_new = [];
            $list_partenaires_accord_ids = [];
            $list_partenaires_accord = [];


            foreach ($list_partenaires_accord_objet as $key => $partenaire_accord) {


                $list_partenaires_accord_ids[] = $partenaire_accord->id;


                $partenaire_accord->date_signature = $partenaire_accord->pivot->date_signature;

                $etape = PivotAccordEtape::where("accord_id", $accordCooperation->id)
                    ->where("partenaire_id", $partenaire_accord->id)
                    ->where("active", "oui")
                    ->orderBy("date_etape_accord", "desc")
                    ->take(1)
                    ->get();


                $etape_accord = new EtapeAccord();

                if (count($etape) > 0) {

                    $partenaire_accord->information_additionnelle = $etape[0]->info ?? "";

                    $etape_accord = EtapeAccord::find($etape[0]->etape_accord_id);
                } else {
                    $partenaire_accord->information_additionnelle = "";
                }


                $partenaire_accord->etape_accord = $etape_accord;

                $list_partenaires_accord_objet_new[] = $partenaire_accord;
                $list_partenaires_accord[] = ["id" => $partenaire_accord->id, "date_signature" => $partenaire_accord->pivot->date_signature];
            }

            if ((session()->has("accord_a_modifie_id") && session()->get("accord_a_modifie_id") != $accordCooperation->id)
                || !session()->has("accord_a_modifie_id")
            ) {

                session()->put("list_partenaires_accord_objet", $list_partenaires_accord_objet_new);
                session()->put("list_partenaires_accord_ids", $list_partenaires_accord_ids);
                session()->put("list_partenaires_accord", $list_partenaires_accord);
            }




            //selection des établissements cibles
            $etablissement_cibles_accord = $accordCooperation->etablissement_cible_accord_cooperation()->get();

            $list_etablissements_cibles_accord = [];
            $list_etablissements_cibles_accord_ids = [];
            $list_etablissements_accord_objet = [];



            foreach ($etablissement_cibles_accord as $key => $etablissement) {

                $etablissement->appellation = $etablissement->pivot_appellation;

                $partenaire_affilie = Partenaire::find($etablissement->partenaire_id);

                $etablissement->partenaireAffilie()->associate($partenaire_affilie);

                $list_etablissements_cibles_accord_ids[] = $etablissement->id . "_" . $etablissement->partenaire_id;

                $list_etablissements_cibles_accord[] = ["id" => $etablissement->id, "appellation" => $etablissement->pivot->appellation, "partenaire_id" => $etablissement->partenaire_id];

                $list_etablissements_accord_objet[] = $etablissement;
            }


            //selection des établissements cibles qui n'existent pas dans la table structure_affiliée : ex: Tous les établissements

            $list_etabl_cibles_extras = EtablissementCibleAccordCooperation::
                // where("partenaire_id",0)
                Where("structure_affiliee_partenaire_id", 0)
                ->where("accord_cooperation_id", $accordCooperation->id)
                ->get();


            foreach ($list_etabl_cibles_extras as $key2 => $etabl_cibl) {



                $structure_affiliee = new StructureAffilieePartenaire();

                $partenaire = new Partenaire();

                if ($etabl_cibl->partenaire_id != 0) {

                    $partenaire = Partenaire::find($etabl_cibl->partenaire_id);
                }

                $structure_affiliee->id = $etabl_cibl->structure_affiliee_partenaire_id;
                $structure_affiliee->partenaire_id = $etabl_cibl->partenaire_id;

                $structure_affiliee->appellation = $etabl_cibl->appellation;
                $structure_affiliee->nom_structure = $etabl_cibl->appellation;
                $structure_affiliee->pivot = $etabl_cibl;

                $structure_affiliee->partenaireAffilie()->associate($partenaire);



                $list_etablissements_cibles_accord_ids[] = $etabl_cibl->structure_affiliee_partenaire_id . "_" . $etabl_cibl->partenaire_id;

                $list_etablissements_cibles_accord[] = ["id" => $etabl_cibl->structure_affiliee_partenaire_id, "appellation" => $etabl_cibl->appellation, "partenaire_id" => $etabl_cibl->partenaire_id];

                $list_etablissements_accord_objet[] = $structure_affiliee;
            }




            if ((session()->has("accord_a_modifie_id") && session()->get("accord_a_modifie_id") != $accordCooperation->id)
                || !session()->has("accord_a_modifie_id")
            ) {
                session()->put("list_etablissements_cibles_accord", $list_etablissements_cibles_accord);
                session()->put("list_etablissements_cibles_accord_ids", $list_etablissements_cibles_accord_ids);
                session()->put("list_etablissements_accord_objet", $list_etablissements_accord_objet);
            }



            $list_partenaires = [];

            if (Auth::user()->universite_id != 0 && Auth::user()->portee_vue == "universite") {

                $list_universites_user = explode(",", Auth::user()->universite_id);
                $list_partenaires = Partenaire::whereIn("partenaires.id", $list_universites_user);


                if (count($list_universites_user) == 1) { //si cet utilisateur ne couvre qu'une seule université

                    $list_etablissements_universite = StructureAffilieePartenaire::with("partenaireAffilie")
                        ->whereIn("partenaire_id", explode(",", Auth::user()->universite_id))
                        ->get();

                    session()->put("etablissement_partenaire_beninois", $list_etablissements_universite);
                }
            } else {
                $list_partenaires = Partenaire::all();
            }


            if (session()->has("list_partenaires_accord_ids")) {

                $list_ids_partenaires = session()->get("list_partenaires_accord_ids");

                $list_etablissements = StructureAffilieePartenaire::with("partenaireAffilie")->whereIn("partenaire_id", $list_ids_partenaires)->get();
            } else {
                $list_etablissements = StructureAffilieePartenaire::with("partenaireAffilie")->get();
            }

            // $list_natures_accords = NatureAccord::orderBy("intitule_nature")->get();

            // $all_etapes_accords = EtapeAccord::all();

            $list_natures_accords = NatureAccord::where("active", "oui")
                ->orderBy("intitule_nature", "asc")->get();


            $all_etapes_accords = EtapeAccord::where("active_use", "oui")
                ->get();

            session()->put("accord_a_modifie_id", $accordCooperation->id);
        }

        return view("admin.accord-cooperation.create-accord-cooperation", compact("list_accords_cadres", "all_etapes_accords", "list_natures_accords", "list_etablissements", "list_partenaires", "accordCooperation"));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AccordCooperation  $accordCooperation
     * @return \Illuminate\Http\Response
     */
    public function update(ModifierAccordCooperationRequest $request, AccordCooperation $accordCooperation)
    {

        if (!Auth::user()->isAuthorized("accord_cooperation", "edit")) {

            abort(403);
        }


        if (
            session()->has("list_partenaires_accord_objet")  && count(session()->get("list_partenaires_accord_objet")) > 0
            && session()->has("list_etablissements_accord_objet") && count(session()->get("list_etablissements_accord_objet")) > 0
        ) {

            $fileName  = $accordCooperation->document;
            $full_fileName  = $accordCooperation->url_download_accord;

            if ($request->hasFile("document")) {


                $name = $request->file('document')->getClientOriginalName();
                // $fileName = time().'-'.$name.'.'.$request->document->extension();
                $fileName = time() . '-' . Str::slug($request->intitule) . "." . $request->document->extension();

                $dossier = "storage/files/accord_cooperation/";
                $request->document->move($dossier, $fileName);

                $full_filename = $dossier . $fileName;
            }


            $accordCooperation->intitule = $request->intitule;
            $accordCooperation->slug = $request->slug;
            $accordCooperation->reference_accord = $request->reference_accord;
            $accordCooperation->nature_accord = $request->nature_accord;
            $accordCooperation->resume_accord = $request->resume_accord;
            $accordCooperation->reference_accord_cadre = $request->reference_accord_cadre;
            $accordCooperation->description_complete_accord = $request->description_complete_accord;
            $accordCooperation->partenaire_beninois_id = $request->partenaire_beninois_id;
            $accordCooperation->date_signature = $request->date_premiere_signature_accord;
            $accordCooperation->date_premiere_signature_accord = $request->date_premiere_signature_accord;
            $accordCooperation->etablissement_partenaire_beninois = $request->etablissement_partenaire_beninois;
            $accordCooperation->document = $full_fileName;
            $accordCooperation->url_download_accord = $full_fileName;
            $accordCooperation->statut_accord = $request->statut_accord;
            $accordCooperation->duree_accord_annee = $request->duree_accord_annee;
            $accordCooperation->categorie_accord = $request->categorie_accord;
            $accordCooperation->domaine = implode(",", $request->domaine);


            //Je ne pense pas que ce soit nécessaire de changer ces données
            // $accordCooperation->partenaire_ayant_cree_accord = Auth::user()->universite_id; // L'université de l'administrateur ayant créé cet enregistrement d'accord de coopération dans la base de données
            // $accordCooperation->user_created = Auth::user()->id; // L'identifiant de l'utilisateur ayant créé l'accord dans la base



            $accord_save =  $accordCooperation->save();


            if ($accord_save == true) {

                //enregistrer les partenaires
                $list_partenaires_accord_objet = [];

                if (session()->has("list_partenaires_accord_objet")) {


                    //on supprime d'abord tous les tuples concernant cet accord dans la table pivot


                    DB::table('accord_cooperation_partenaire_relationships')
                        ->where(
                            "accord_cooperation_id",
                            $accordCooperation->id
                        )->delete();

                    DB::table("pivot_accord_etapes")
                        ->where("accord_id", $accordCooperation->id)->delete();



                    $list_partenaires_accord_objet = session()->get("list_partenaires_accord_objet");


                    //Enregistrement du partenae beninois
                    $accord_partenaire = new AccordCooperationPartenaireRelationship();

                    $partenaire_b = Partenaire::find($request->partenaire_beninois_id);

                    $accord_partenaire->partenaire_id = $request->partenaire_beninois_id;
                    $accord_partenaire->accord_cooperation_id = $accordCooperation->id;
                    $accord_partenaire->type_partenaire_accord = $partenaire_b->type_partenaire;
                    $accord_partenaire->date_signature = $request->date_premiere_signature_accord;
                    $accord_partenaire->save();

                    foreach ($list_partenaires_accord_objet as $key => $partenaire_accord) {

                        $accord_partenaire = new AccordCooperationPartenaireRelationship();

                        $accord_partenaire->partenaire_id = $partenaire_accord->id;
                        $accord_partenaire->accord_cooperation_id = $accordCooperation->id;
                        $accord_partenaire->type_partenaire_accord = $partenaire_accord->type_partenaire;
                        $accord_partenaire->date_signature = $partenaire_accord->date_signature;
                        $accord_partenaire->save();



                        //etape de l'accord


                        $pivot_etape = new PivotAccordEtape();
                        $pivot_etape->accord_id = $accordCooperation->id;
                        $pivot_etape->partenaire_id = $partenaire_accord->id;
                        $pivot_etape->etape_accord_id = $partenaire_accord->etape_accord->id;
                        $pivot_etape->info = $partenaire_accord->information_additionnelle;
                        $pivot_etape->save();
                    }

                    session()->forget("list_partenaires_accord_objet");
                    session()->forget("list_partenaires_accord");
                    session()->forget("list_partenaires_accord_ids");
                }


                //enregistrer les etablissements cibles
                $list_etablissements_accord_objet = [];

                if (session()->has("list_etablissements_accord_objet")) {

                    //supprime tous les tuples concernant les établissements cibles de l'accord
                    DB::table('etabl_cibles_accords')
                        ->where("accord_cooperation_id", $accordCooperation->id)->delete();

                    $list_etablissements_accord_objet = session()->get("list_etablissements_accord_objet");

                    foreach ($list_etablissements_accord_objet as $key => $etablissement_cible) {

                        $etablissement_cible_accord = new EtablissementCibleAccordCooperation();

                        $etablissement_cible_accord->partenaire_id = $etablissement_cible->partenaireAffilie->id ?? 0;
                        $etablissement_cible_accord->accord_cooperation_id = $accordCooperation->id;
                        $etablissement_cible_accord->structure_affiliee_partenaire_id = $etablissement_cible->id ?? 0;
                        $etablissement_cible_accord->appellation = $etablissement_cible->appellation;
                        $etablissement_cible_accord->save();
                    }

                    session()->forget("list_etablissements_accord_objet");
                    session()->forget("list_etablissements_cibles_accord");
                    session()->forget("list_etablissements_cibles_accord_ids");
                }


                // //enregistrement des natures de l'accord
                // $all_natures_selected = $request->nature_accord_id;

                // DB::table('pivot_accord_nature_accords')->where("accord_cooperation_id", $accordCooperation->id)->delete();

                // foreach ($all_natures_selected as $key => $nature_accord_id) {

                //     $pivot_nature_accord = new PivotAccordNatureAccord();

                //     $pivot_nature_accord->accord_cooperation_id = $accordCooperation->id;
                //     $pivot_nature_accord->nature_accord_id = $nature_accord_id;
                //     $pivot_nature_accord->save();

                // }
            }
        } else {
            $message = "Veuillez donnez les partenaires et/ou les établissements cibles";
            $code_erreur = 1;

            return redirect()->route("accord-cooperation.create")->with([
                "message" =>  $message,
                "code_erreur" => $code_erreur
            ])->withInput();
        }

        session()->forget("accord_a_modifie_id");

        return redirect()->route("accord-cooperation.create")->with([
            "message" =>  "Accord de coopération bien modifié....",
            "code_erreur" => 0
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AccordCooperation  $accordCooperation
     * @return \Illuminate\Http\Response
     */
    public function destroy(AccordCooperation $accordCooperation)
    {
        //
    }



    public function effacerToutLeFormulaireAccordCooperation(Request $request)
    {

        session()->forget("etablissement_partenaire_beninois");
        session()->forget("list_partenaires_accord_objet");
        session()->forget("list_etablissements_accord_objet");


        return redirect()->route("accord-cooperation.create");
    }
}
