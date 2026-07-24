<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\ObjectifSpecifique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ObjectifSepcifiqueController extends Controller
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
        //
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
        if (!Auth::user()->isAuthorized("objectif_specifique","read")){

            abort(403);
        }

        $objectif_specifique = ObjectifSpecifique::with([

            "projetConcerne",
            "projetConcerne.accordConcerne","listeActionsObjectifSpecifique"

        ])->find($id);

        // dd($objectif_specifique);


        $count_activites=0;
        $count_taches=0;


        $autres_objectif_specifiques_similaires = [];

        

        if($objectif_specifique){

            $autres_objectif_specifiques_similaires = ObjectifSpecifique::with(
                [   
                    "projetConcerne",
                    "projetConcerne.accordConcerne","listeActionsObjectifSpecifique"
                ]
            )->where("projet_id",$objectif_specifique->projet_id)
            ->where("id","<>", $objectif_specifique->id)
            ->get();




            $pourcentage_execution = DB::table('tache_activites')
            ->join("activite_relatives_actions","activite_relatives_actions.id","=","tache_activites.activite_obj_spec_id")
            ->join("actions_obj_specifiques","actions_obj_specifiques.id","=","activite_relatives_actions.actions_obj_specifique_id")
            ->join("objectif_specifiques","objectif_specifiques.id","=","actions_obj_specifiques.objectif_specifique_id")
            ->where("objectif_specifique_id",$objectif_specifique->id)
            ->avg("pourcentage_execution");

            
            $etat_execution = $pourcentage_execution < 100 ? "En cours ":"Terminé";


            $objectif_specifique->pourcentage_execution=round($pourcentage_execution,2);
            $objectif_specifique->etat_execution=$etat_execution;

            $objectif_specifique->projetConcerne = $objectif_specifique->projetConcerne()->get()[0];


            $count_activites = DB::table('activite_relatives_actions')
            ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
            ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
            ->where("objectif_specifiques.id", $objectif_specifique->id)
            ->count();

            
            
        $count_taches = DB::table('tache_activites')
        ->join("activite_relatives_actions", "activite_relatives_actions.id", "=", "tache_activites.activite_obj_spec_id")
            ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
            ->join("objectif_specifiques", "actions_obj_specifiques.objectif_specifique_id", "=", "objectif_specifiques.id")
            ->where("objectif_specifiques.id", $objectif_specifique->id)
            ->count();
            
            $objectif_specifique->count_activites = $count_activites;
            $objectif_specifique->count_taches = $count_taches;
        }


        return view("admin.objectif-specifique.show-objectif-specifique", compact("count_taches", "count_activites", "autres_objectif_specifiques_similaires","objectif_specifique"));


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
