<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\AccordCooperation;
use App\Models\ActionProjet;
use App\Models\ObjectifSpecifique;
use App\Models\Projet;
use App\Models\TacheActivite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ActionProjetController extends Controller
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


        if(session()->has("id_projet")){

            $id_projet = session()->get("id_projet");

            $list_objectifs_specifiques_actions = ObjectifSpecifique::with("listeActionsObjectifSpecifique")
            ->where("projet_id",$id_projet)
            ->get();

            session()->put("list_objectifs_specifiques_actions",$list_objectifs_specifiques_actions);
        }

        $list_actions = [];
        return view("admin.actions-projet.index-actions-projet",compact("all_projets","list_actions","all_accords"));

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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (!Auth::user()->isAuthorized("actions","read")){

            abort(403);
        }


        $action = ActionProjet::with([

            "objectifSpecifiqueConcerne", "objectifSpecifiqueConcerne.projetConcerne",
            "objectifSpecifiqueConcerne.projetConcerne.accordConcerne","listeActivites"

        ])->find($id);



        $autres_actions_similaires = [];

        if($action){

            $autres_actions_similaires = ActionProjet::with(
                [
                    "objectifSpecifiqueConcerne", "objectifSpecifiqueConcerne.projetConcerne",
                    "objectifSpecifiqueConcerne.projetConcerne.accordConcerne","listeActivites"
                ]
            )->where("objectif_specifique_id",$action->objectif_specifique_id)
            ->where("id","<>", $action->id)
            ->get();


            $pourcentage_execution = DB::table('tache_activites')
            ->join("activite_relatives_actions","activite_relatives_actions.id","=","tache_activites.activite_obj_spec_id")
            ->join("actions_obj_specifiques","actions_obj_specifiques.id","=","activite_relatives_actions.actions_obj_specifique_id")
            ->where("actions_obj_specifique_id",$action->id)
            ->avg("pourcentage_execution");


            $etat_execution = $pourcentage_execution < 100 ? "En cours ":"Terminé";


            $action->pourcentage_execution=round($pourcentage_execution,2);
            $action->etat_execution=$etat_execution;


            $action->objectifSpecifiqueConcerne = $action->objectifSpecifiqueConcerne()->get()[0];

        }

        return view("admin.actions-projet.show-actions-projet", compact("autres_actions_similaires","action"));


    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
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
}
