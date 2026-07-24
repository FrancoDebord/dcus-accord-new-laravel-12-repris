<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\EnregistrerTacheRequest;
use App\Http\Requests\ModifierTacheRequest;
use App\Models\AccordCooperation;
use App\Models\ActionProjet;
use App\Models\ActiviteActionProjet;
use App\Models\OrganeTutelle;
use App\Models\Projet;
use App\Models\TacheActivite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TacheActiviteController extends Controller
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

        if(session()->has("id_accord")){

            $all_projets = Projet::where("accord_cooperation_id",session()->get("id_accord"))->get();
        }

        session()->put("all_projets",$all_projets);


        if(session()->has("activite_selectionnee")) {

            $list_taches =TacheActivite::with([
                "structureAssociee","structureResponsable","activiteConcernee"
            ])->where("activite_obj_spec_id",session()->get("activite_selectionnee"))
            ->get();
        }
        else{

            $list_taches =TacheActivite::with([
                "structureAssociee","structureResponsable","activiteConcernee"
            ])
            ->groupBy("id","etat_execution")
            ->get();
        }


        foreach ($list_taches as $key => $tache) {

            $list_taches [$key]->url_edit = route("taches-activites.edit",$tache->id);
            $list_taches [$key]->url_show = route("taches-activites.show",$tache->id);
            $list_taches [$key]->date_debut = date("d/m/Y", strtotime($tache->date_debut));
            $list_taches [$key]->date_fin = date("d/m/Y", strtotime($tache->date_fin));
        }

        session()->put("list_taches_activites",$list_taches);


        return view("admin.taches-activites.index-taches-activites",compact("all_accords","all_projets"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        if (!Auth::user()->isAuthorized("tache","create")){

            abort(403);
        }

        $tache = new TacheActivite();

        $all_organe_tutelle =  OrganeTutelle::all();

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


        if($request->get("id_activite")){

            $activite = ActiviteActionProjet::find($request->get("id_activite"));


            if($activite){

                session()->put("activite_selectionnee",$request->get("id_activite"));


                $action_concernee = $activite->actionConcernee()->get()[0];
                session()->put("action_selectionnee",$action_concernee->id);

                $objectif_concerne = $action_concernee->objectifSpecifiqueConcerne()->get()[0];
                session()->put("objectif_specifique_selectionne",$objectif_concerne->id);

                $projet_concerne = $objectif_concerne->projetConcerne()->get()[0];
                session()->put("id_projet",$projet_concerne->id);

                $accord_concerne = $projet_concerne->accordConcerne()->get()[0];
                session()->put("id_accord",$accord_concerne->id);



                $list_activites = $action_concernee->listeActivites()->get();
                $list_actions = $objectif_concerne->listeActionsObjectifSpecifique()->get();

                $list_objectifs_specifiques = $projet_concerne->listeObjectifsSpecifiques()->get();
                $all_projets = $accord_concerne->listProjetsAccord()->get();


                session()->put("all_projets",$all_projets);
                session()->put("objectifs_specifiques_projet_session",$list_objectifs_specifiques);
                session()->put("list_actions_objectif_specifique_tache",$list_actions);
                session()->put("list_activites_actions_tache",$list_activites);


            }
            elseif(session()->has("id_accord")){

                $all_projets = Projet::where("accord_cooperation_id",session()->get("id_accord"))->get();
                session()->put("all_projets",$all_projets);
            }
        }
        elseif(session()->has("id_accord")){

            $all_projets = Projet::where("accord_cooperation_id",session()->get("id_accord"))->get();
            session()->put("all_projets",$all_projets);
        }





        return view("admin.taches-activites.create-taches-activite",compact("tache","all_organe_tutelle", "all_accords","all_projets"));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EnregistrerTacheRequest $request)
    {
        if (!Auth::user()->isAuthorized("tache","create")){

            abort(403);
        }

        $tache = TacheActivite::create($request->all());


        return redirect()->route("taches-activites.create")->with(
            "message","Tâche enregistrée avec succès"
        );
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TacheActivite  $tacheActivite
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        if (!Auth::user()->isAuthorized("tache","read")){

            abort(403);
        }

        $tache = TacheActivite::with([
            "activiteConcernee","structureAssociee","structureResponsable"
        ])->find($id);

        $autres_taches_similiaires = [];

        if($tache){

            $autres_taches_similiaires =TacheActivite::with([
                "activiteConcernee","structureAssociee","structureResponsable"
            ])->where("activite_obj_spec_id", $tache->activite_obj_spec_id)
            ->where("id","<>",$tache->id)
            ->get();


            $tache->activiteConcernee = $tache->activiteConcernee()->get()[0];
        }

        return view("admin.taches-activites.show-tache-activite", compact("tache","autres_taches_similiaires"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TacheActivite  $tache
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        if (!Auth::user()->isAuthorized("tache","edit")){

            abort(403);
        }

       $tache = TacheActivite::find($id);

        $all_organe_tutelle =  OrganeTutelle::all();

        $all_accords = AccordCooperation::all();

        $all_projets = Projet::all();

        if(session()->has("id_accord")){

            $all_projets = Projet::where("accord_cooperation_id",session()->get("id_accord"))->get();
        }

        session()->put("all_projets",$all_projets);


        return view("admin.taches-activites.create-taches-activite",compact("tache","all_organe_tutelle", "all_accords","all_projets"));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TacheActivite  $tacheActivite
     * @return \Illuminate\Http\Response
     */
    public function update(ModifierTacheRequest $request, $id)
    {

        if (!Auth::user()->isAuthorized("tache","edit")){

            abort(403);
        }

        $tache = TacheActivite::find($id);

        if($tache){

            $tache->update($request->all());
        }
        else
        {
            return redirect()->route("taches-activites.edit",$id)->with(
                [
                    "message"=>"La tâche que vous voulez modifier n'existe pas..",
                    "code_erreur"=>1
                ]
            )->withInput();

        }

        return redirect()->route("taches-activites.create")->with(
            [
                "message"=>"Tâche bien modifiée..",
                "code_erreur"=>0
            ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TacheActivite  $tacheActivite
     * @return \Illuminate\Http\Response
     */
    public function destroy(TacheActivite $tacheActivite)
    {
        //
    }
}
