<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\ActiviteHorsProjet;
use Illuminate\Http\Request;
use App\Models\AccordCooperation;
use App\Models\Participants;
use App\Http\Requests\EnregistrerActiviteHPRequest;
use App\Http\Requests\ModifierActiviteHPRequest;

use App\Models\ActiviteHorsProjetParticipant;
use Illuminate\Support\Facades\Auth;

class ActiviteHorsProjetController extends Controller
{
    public function __construct()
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


        $list_activite_hors_projet = ActiviteHorsProjet::with(["participantsactivitesHP","accordscooperation"])->get();

        return view("admin.activites_hors_projet.index-activites-hors-projet",compact("list_activite_hors_projet"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        if (!Auth::user()->isAuthorized("activite_hors_projet","create")){

            abort(403);
        }

        $activiteHorsProjet = new ActiviteHorsProjet;

        $all_accord_cooperation = AccordCooperation::orderBy("intitule","desc")->get();
        $all_participants = Participants::orderBy("nom_complet","asc")->get();

        // dd($activiteHorsProjet);

        return view("admin.activites_hors_projet.create-activites-hors-projet", compact("activiteHorsProjet", "all_accord_cooperation","all_participants"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EnregistrerActiviteHPRequest $request)
    {

        if (!Auth::user()->isAuthorized("activite_hors_projet","create")){

            abort(403);
        }

        $activiteshp = ActiviteHorsProjet::create($request->all());
        $tab_id_participants = $request->participants;
        // dd($cont);

        // $tab_id_participants = explode(",",$request->participants);
        foreach($tab_id_participants as $participant_id)
        {
            $pivot = new ActiviteHorsProjetParticipant();
            $pivot->participant_id = $participant_id;
            $pivot->activites_hors_projet_id = $activiteshp->id;
            $pivot->save();
        }
        return redirect()->route("activitehorsprojet.create")->with("message","Activité hors projet  bien enregistré...");
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ActiviteHorsProjet  $activiteHorsProjet
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        if (!Auth::user()->isAuthorized("activite_hors_projet","create")){

            abort(403);
        }
        $activiteHorsProjet = ActiviteHorsProjet::find($id);
        $president = $activiteHorsProjet->president_activite()->get();
        // $nomPresident = $president->nom_complet;
        $list_partcipants = $activiteHorsProjet->participantsactivitesHP()->get();
// dd($list_partcipants);
        // $list_structures_affiliees = $partenaire->listStructuresAffiliees()->get();

        // $accords_cooperation_impliques = $partenaire->accordsCooperations()->paginate(8);

        return view("admin.activites_hors_projet.show-act-hor-projet",compact("activiteHorsProjet","list_partcipants","president"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ActiviteHorsProjet  $activiteHorsProjet
     * @return \Illuminate\Http\Response
     */
    public function edit( $id)
    {

        if (!Auth::user()->isAuthorized("activite_hors_projet","edit")){

            abort(403);
        }

        $activiteHorsProjet= ActiviteHorsProjet::find($id);
        // dd($activiteHorsProjet);
        $all_accord_cooperation = AccordCooperation::orderBy("intitule","desc")->get();
        $all_participants = Participants::orderBy("nom_complet","asc")->get();
        return view("admin.activites_hors_projet.create-activites-hors-projet", compact("activiteHorsProjet", "all_accord_cooperation","all_participants"));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ActiviteHorsProjet  $activiteHorsProjet
     * @return \Illuminate\Http\Response
     */
    public function update(ModifierActiviteHPRequest $request, $id)
    {

        if (!Auth::user()->isAuthorized("activite_hors_projet","edit")){

            abort(403);
        }


        $activiteHorsProjet= ActiviteHorsProjet::find($id);
        $id_supp = $activiteHorsProjet->id;

        ActiviteHorsProjetParticipant::where('activites_hors_projet_id',$id_supp)->delete();
// dd(ActiviteHorsProjetParticipant::where("activites_hors_projet_id",4)->get());
        $activiteHorsProjet->update($request->all());
        // dd($activiteHorsProjet);
        $tab_id_participants = $request->participants;

        foreach($tab_id_participants as $participant_id)
        {
            $pivot = new ActiviteHorsProjetParticipant();
            $pivot->participant_id = $participant_id;
            $pivot->activites_hors_projet_id = $activiteHorsProjet->id;
            $pivot->save();
        }

        return redirect()->route("activitehorsprojet.create")->with("message","Activité hors projet bien mis à jour...");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ActiviteHorsProjet  $activiteHorsProjet
     * @return \Illuminate\Http\Response
     */
    public function destroy(ActiviteHorsProjet $activiteHorsProjet)
    {
        //
    }
}
