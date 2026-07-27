<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Projets\ActionProjetRequest;
use App\Models\ActionProjet;
use App\Models\ObjectifSpecifique;
use Illuminate\Support\Facades\Auth;

class ActionProjetController extends Controller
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

        $list_actions = ActionProjet::with(['objectifSpecifique.projet'])->orderBy('created_at', 'desc')->get();

        return view('admin.actions-projet.index-actions-projet', compact('list_actions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function create(\Illuminate\Http\Request $request)
    {
        if (! Auth::user()->can('create', [ActionProjet::class, ActionProjet::class])) {
            abort(403);
        }

        $action = new ActionProjet();
        $list_objectifs = ObjectifSpecifique::with('projet')->orderBy('intitule')->get();
        $objectifSelectionne = $request->integer('objectif_specifique_id') ?: null;

        return view('admin.actions-projet.create-actions-projet', compact('action', 'list_objectifs', 'objectifSelectionne'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\Admin\Projets\ActionProjetRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ActionProjetRequest $request)
    {
        $action = ActionProjet::create($request->validated());

        return redirect()->route('actions.show', $action->id)->with('message', 'Action bien enregistrée...');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ActionProjet  $action
     * @return \Illuminate\Http\Response
     */
    public function show(ActionProjet $action)
    {
        if (! Auth::user()->hasPermission('actions', 'read')) {
            abort(403);
        }

        $action->load(['objectifSpecifique.projet.accord', 'activites']);

        $autres_actions_similaires = ActionProjet::where('objectif_specifique_id', $action->objectif_specifique_id)
            ->where('id', '!=', $action->id)
            ->get();

        $taches = \App\Models\TacheActivite::whereHas('activite', fn ($q) => $q->where('action_obj_specifique_id', $action->id));
        $pourcentage_execution = round($taches->avg('pourcentage_execution') ?? 0, 2);
        $etat_execution = $pourcentage_execution < 100 ? 'En cours' : 'Terminé';

        return view('admin.actions-projet.show-actions-projet', compact('action', 'autres_actions_similaires', 'pourcentage_execution', 'etat_execution'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ActionProjet  $action
     * @return \Illuminate\Http\Response
     */
    public function edit(ActionProjet $action)
    {
        if (! Auth::user()->can('update', $action)) {
            abort(403);
        }

        $list_objectifs = ObjectifSpecifique::with('projet')->orderBy('intitule')->get();
        $objectifSelectionne = $action->objectif_specifique_id;

        return view('admin.actions-projet.create-actions-projet', ['action' => $action, 'list_objectifs' => $list_objectifs, 'objectifSelectionne' => $objectifSelectionne]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Admin\Projets\ActionProjetRequest  $request
     * @param  \App\Models\ActionProjet  $action
     * @return \Illuminate\Http\Response
     */
    public function update(ActionProjetRequest $request, ActionProjet $action)
    {
        $action->update($request->validated());

        return redirect()->route('actions.show', $action->id)->with('message', 'Action bien mise à jour...');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ActionProjet  $action
     * @return \Illuminate\Http\Response
     */
    public function destroy(ActionProjet $action)
    {
        if (! Auth::user()->can('delete', $action)) {
            abort(403);
        }

        $action->delete();

        return response()->json(['code_erreur' => 0]);
    }
}
