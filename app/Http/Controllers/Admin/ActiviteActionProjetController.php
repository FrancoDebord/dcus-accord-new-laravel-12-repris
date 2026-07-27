<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Projets\ActiviteActionProjetRequest;
use App\Models\ActionProjet;
use App\Models\ActiviteActionProjet;
use App\Models\TacheActivite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActiviteActionProjetController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (! Auth::user()->hasPermission('admin', 'read')) {
            abort(403);
        }

        $list_activites = ActiviteActionProjet::with(['action.objectifSpecifique.projet'])->orderBy('created_at', 'desc')->get();

        return view('admin.activites-projet.index-activites-projet', compact('list_activites'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        if (! Auth::user()->can('create', [ActiviteActionProjet::class, ActiviteActionProjet::class])) {
            abort(403);
        }

        $activite = new ActiviteActionProjet();
        $list_actions = ActionProjet::with('objectifSpecifique')->orderBy('intitule')->get();
        $actionSelectionnee = $request->integer('action_obj_specifique_id') ?: null;

        return view('admin.activites-projet.create-activites-projet', compact('activite', 'list_actions', 'actionSelectionnee'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\Admin\Projets\ActiviteActionProjetRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ActiviteActionProjetRequest $request)
    {
        $activite = ActiviteActionProjet::create($request->validated());

        return redirect()->route('activites.show', $activite->id)->with('message', 'Activité bien enregistrée...');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ActiviteActionProjet  $activite
     * @return \Illuminate\Http\Response
     */
    public function show(ActiviteActionProjet $activite)
    {
        if (! Auth::user()->hasPermission('activites', 'read')) {
            abort(403);
        }

        $activite->load(['action.objectifSpecifique.projet.accord', 'taches']);

        $autres_activites_similaires = ActiviteActionProjet::where('action_obj_specifique_id', $activite->action_obj_specifique_id)
            ->where('id', '!=', $activite->id)
            ->get();

        $pourcentage_execution = round(TacheActivite::where('activite_relative_action_id', $activite->id)->avg('pourcentage_execution') ?? 0, 2);
        $etat_execution = $pourcentage_execution < 100 ? 'En cours' : 'Terminé';

        return view('admin.activites-projet.show-activite-projet', compact('activite', 'autres_activites_similaires', 'pourcentage_execution', 'etat_execution'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ActiviteActionProjet  $activite
     * @return \Illuminate\Http\Response
     */
    public function edit(ActiviteActionProjet $activite)
    {
        if (! Auth::user()->can('update', $activite)) {
            abort(403);
        }

        $list_actions = ActionProjet::with('objectifSpecifique')->orderBy('intitule')->get();
        $actionSelectionnee = $activite->action_obj_specifique_id;

        return view('admin.activites-projet.create-activites-projet', ['activite' => $activite, 'list_actions' => $list_actions, 'actionSelectionnee' => $actionSelectionnee]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Admin\Projets\ActiviteActionProjetRequest  $request
     * @param  \App\Models\ActiviteActionProjet  $activite
     * @return \Illuminate\Http\Response
     */
    public function update(ActiviteActionProjetRequest $request, ActiviteActionProjet $activite)
    {
        $activite->update($request->validated());

        return redirect()->route('activites.show', $activite->id)->with('message', 'Activité bien mise à jour...');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ActiviteActionProjet  $activite
     * @return \Illuminate\Http\Response
     */
    public function destroy(ActiviteActionProjet $activite)
    {
        if (! Auth::user()->can('delete', $activite)) {
            abort(403);
        }

        $activite->delete();

        return response()->json(['code_erreur' => 0]);
    }
}
