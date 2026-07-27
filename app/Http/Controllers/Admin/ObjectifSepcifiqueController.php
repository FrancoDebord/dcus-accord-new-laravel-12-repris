<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Projets\ObjectifSpecifiqueRequest;
use App\Models\ActionProjet;
use App\Models\ObjectifSpecifique;
use App\Models\Projet;
use App\Models\TacheActivite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ObjectifSepcifiqueController extends Controller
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

        $list_objectifs = ObjectifSpecifique::with('projet')->orderBy('created_at', 'desc')->get();

        return view('admin.objectif-specifique.index-objectif-specifique', compact('list_objectifs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        if (! Auth::user()->can('create', [ObjectifSpecifique::class, ObjectifSpecifique::class])) {
            abort(403);
        }

        $objectifSpecifique = new ObjectifSpecifique();
        $list_projets = Projet::orderBy('intitule_projet')->get();
        $projetSelectionne = $request->integer('projet_id') ?: null;

        return view('admin.objectif-specifique.create-objectif-specifique', compact('objectifSpecifique', 'list_projets', 'projetSelectionne'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\Admin\Projets\ObjectifSpecifiqueRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ObjectifSpecifiqueRequest $request)
    {
        $objectifSpecifique = ObjectifSpecifique::create($request->validated());

        return redirect()->route('objectif-specifique.show', $objectifSpecifique->id)->with('message', 'Objectif spécifique bien enregistré...');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ObjectifSpecifique  $objectif_specifique
     * @return \Illuminate\Http\Response
     */
    public function show(ObjectifSpecifique $objectif_specifique)
    {
        if (! Auth::user()->hasPermission('objectif_specifique', 'read')) {
            abort(403);
        }

        $objectif_specifique->load(['projet.accord', 'actions']);

        $autres_objectif_specifiques_similaires = ObjectifSpecifique::where('projet_id', $objectif_specifique->projet_id)
            ->where('id', '!=', $objectif_specifique->id)
            ->get();

        $actionIds = $objectif_specifique->actions->pluck('id');
        $count_activites = \App\Models\ActiviteActionProjet::whereIn('action_obj_specifique_id', $actionIds)->count();
        $count_taches = TacheActivite::whereHas('activite', fn ($q) => $q->whereIn('action_obj_specifique_id', $actionIds))->count();

        return view('admin.objectif-specifique.show-objectif-specifique', compact(
            'objectif_specifique', 'autres_objectif_specifiques_similaires', 'count_activites', 'count_taches'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ObjectifSpecifique  $objectif_specifique
     * @return \Illuminate\Http\Response
     */
    public function edit(ObjectifSpecifique $objectif_specifique)
    {
        if (! Auth::user()->can('update', $objectif_specifique)) {
            abort(403);
        }

        $list_projets = Projet::orderBy('intitule_projet')->get();
        $projetSelectionne = $objectif_specifique->projet_id;

        return view('admin.objectif-specifique.create-objectif-specifique', [
            'objectifSpecifique' => $objectif_specifique, 'list_projets' => $list_projets, 'projetSelectionne' => $projetSelectionne,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Admin\Projets\ObjectifSpecifiqueRequest  $request
     * @param  \App\Models\ObjectifSpecifique  $objectif_specifique
     * @return \Illuminate\Http\Response
     */
    public function update(ObjectifSpecifiqueRequest $request, ObjectifSpecifique $objectif_specifique)
    {
        $objectif_specifique->update($request->validated());

        return redirect()->route('objectif-specifique.show', $objectif_specifique->id)->with('message', 'Objectif spécifique bien mis à jour...');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ObjectifSpecifique  $objectif_specifique
     * @return \Illuminate\Http\Response
     */
    public function destroy(ObjectifSpecifique $objectif_specifique)
    {
        if (! Auth::user()->can('delete', $objectif_specifique)) {
            abort(403);
        }

        $objectif_specifique->delete();

        return response()->json(['code_erreur' => 0]);
    }
}
