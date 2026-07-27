<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Projets\TacheActiviteRequest;
use App\Models\ActiviteActionProjet;
use App\Models\TacheActivite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TacheActiviteController extends Controller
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

        $list_taches = TacheActivite::with('activite.action.objectifSpecifique.projet')->orderBy('created_at', 'desc')->get();

        return view('admin.taches-activites.index-taches-activites', compact('list_taches'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        if (! Auth::user()->can('create', [TacheActivite::class, TacheActivite::class])) {
            abort(403);
        }

        $tache = new TacheActivite();
        $list_activites = ActiviteActionProjet::with('action')->orderBy('intitule')->get();
        $activiteSelectionnee = $request->integer('activite_relative_action_id') ?: null;

        return view('admin.taches-activites.create-taches-activite', compact('tache', 'list_activites', 'activiteSelectionnee'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\Admin\Projets\TacheActiviteRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TacheActiviteRequest $request)
    {
        $tache = TacheActivite::create($request->validated());

        return redirect()->route('taches-activites.show', $tache->id)->with('message', 'Tâche bien enregistrée...');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TacheActivite  $taches_activite
     * @return \Illuminate\Http\Response
     */
    public function show(TacheActivite $taches_activite)
    {
        if (! Auth::user()->hasPermission('tache', 'read')) {
            abort(403);
        }

        $taches_activite->load('activite.action.objectifSpecifique.projet');

        $autres_taches_similaires = TacheActivite::where('activite_relative_action_id', $taches_activite->activite_relative_action_id)
            ->where('id', '!=', $taches_activite->id)
            ->get();

        return view('admin.taches-activites.show-tache-activite', [
            'tache' => $taches_activite, 'autres_taches_similaires' => $autres_taches_similaires,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TacheActivite  $taches_activite
     * @return \Illuminate\Http\Response
     */
    public function edit(TacheActivite $taches_activite)
    {
        if (! Auth::user()->can('update', $taches_activite)) {
            abort(403);
        }

        $list_activites = ActiviteActionProjet::with('action')->orderBy('intitule')->get();
        $activiteSelectionnee = $taches_activite->activite_relative_action_id;

        return view('admin.taches-activites.create-taches-activite', [
            'tache' => $taches_activite, 'list_activites' => $list_activites, 'activiteSelectionnee' => $activiteSelectionnee,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Admin\Projets\TacheActiviteRequest  $request
     * @param  \App\Models\TacheActivite  $taches_activite
     * @return \Illuminate\Http\Response
     */
    public function update(TacheActiviteRequest $request, TacheActivite $taches_activite)
    {
        $taches_activite->update($request->validated());

        return redirect()->route('taches-activites.show', $taches_activite->id)->with('message', 'Tâche bien mise à jour...');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TacheActivite  $taches_activite
     * @return \Illuminate\Http\Response
     */
    public function destroy(TacheActivite $taches_activite)
    {
        if (! Auth::user()->can('delete', $taches_activite)) {
            abort(403);
        }

        $taches_activite->delete();

        return response()->json(['code_erreur' => 0]);
    }
}
