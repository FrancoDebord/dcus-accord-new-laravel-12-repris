<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\AccordCooperation;
use App\Models\ActionProjet;
use App\Models\ActiviteActionProjet;
use App\Models\Projet;
use App\Models\TacheActivite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActiviteActionProjetController extends Controller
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
        if (!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $all_accords=[];
        $all_projets=[];


        if(Auth::user()->portee_vue == "universite" && Auth::user()->universite_id != 0){

            $all_accords = AccordCooperation::
            whereIn("partenaire_beninois_id", explode(",",Auth::user()->universite_id))
            ->get();


            $all_projets = Projet::
            join("accord_cooperations","projets.accord_cooperation_id","=","accord_cooperations.id")
            ->whereIn("accord_cooperations.partenaire_beninois_id",explode(",",Auth::user()->universite_id));

        }
        else{

            $all_accords = AccordCooperation::all();
            $all_projets = Projet::all();

        }



        if(session()->has("objectif_specifique_selectionne")){

            $objectif_specifique_id = session()->get("objectif_specifique_selectionne");


            $list_actions_activites = ActionProjet::with("listeActivites")
            ->where("objectif_specifique_id",$objectif_specifique_id)
            ->get();


            session()->put("list_actions_activites",$list_actions_activites);
        }

        return view("admin.activites-projet.index-activites-projet",compact("all_projets","all_accords"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ActiviteActionProjet  $activiteActionProjet
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        if (!Auth::user()->isAuthorized("activites","read")){

            abort(403);
        }

        $activite = ActiviteActionProjet::with([

            "actionConcernee","listeTachesAffiliees","actionConcernee.objectifSpecifiqueConcerne", "actionConcernee.objectifSpecifiqueConcerne.projetConcerne",
            "actionConcernee.objectifSpecifiqueConcerne.projetConcerne.accordConcerne"
        ])->find($id);


        $autres_activites_similaires = [];

        if($activite){

            $autres_activites_similaires = ActiviteActionProjet::with(
                [
                    "actionConcernee","listeTachesAffiliees","actionConcernee.objectifSpecifiqueConcerne", "actionConcernee.objectifSpecifiqueConcerne.projetConcerne",
                    "actionConcernee.objectifSpecifiqueConcerne.projetConcerne.accordConcerne"
                ]
            )->where("actions_obj_specifique_id",$activite->actions_obj_specifique_id)
            ->where("id","<>", $activite->id)
            ->get();


            $list_taches_activites = TacheActivite::where("activite_obj_spec_id",$activite->id)->get();


            $pourcentage_execution = TacheActivite::
            where("activite_obj_spec_id",$activite->id)
            ->avg("pourcentage_execution");


            $etat_execution = $pourcentage_execution < 100 ? "En cours ":"Terminé";


            $activite->pourcentage_execution=round($pourcentage_execution,2);
            $activite->etat_execution=$etat_execution;

            $activite->actionConcernee = $activite->actionConcernee()->get()[0];
        }

        return view("admin.activites-projet.show-activite-projet", compact("autres_activites_similaires","activite","list_taches_activites"));



    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ActiviteActionProjet  $activiteActionProjet
     * @return \Illuminate\Http\Response
     */
    public function edit(ActiviteActionProjet $activiteActionProjet)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ActiviteActionProjet  $activiteActionProjet
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ActiviteActionProjet $activiteActionProjet)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ActiviteActionProjet  $activiteActionProjet
     * @return \Illuminate\Http\Response
     */
    public function destroy(ActiviteActionProjet $activiteActionProjet)
    {
        //
    }
}
