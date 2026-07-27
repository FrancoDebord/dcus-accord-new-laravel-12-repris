<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Projets\ActiviteHorsProjetRequest;
use App\Models\Accord;
use App\Models\ActiviteHorsProjet;
use App\Models\Participants;
use App\Services\ActiviteHorsProjetService;
use Illuminate\Support\Facades\Auth;

class ActiviteHorsProjetController extends Controller
{
    public function __construct(private ActiviteHorsProjetService $activiteHorsProjetService)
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

        $list_activite_hors_projet = ActiviteHorsProjet::with(['participants', 'accord'])->orderBy('date_activite', 'desc')->get();

        return view('admin.activites_hors_projet.index-activites-hors-projet', compact('list_activite_hors_projet'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (! Auth::user()->can('create', [ActiviteHorsProjet::class, ActiviteHorsProjet::class])) {
            abort(403);
        }

        $activiteHorsProjet = new ActiviteHorsProjet();
        $all_accords = Accord::orderBy('intitule')->get();
        $all_participants = Participants::orderBy('nom_complet')->get();

        return view('admin.activites_hors_projet.create-activites-hors-projet', compact('activiteHorsProjet', 'all_accords', 'all_participants'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\Admin\Projets\ActiviteHorsProjetRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ActiviteHorsProjetRequest $request)
    {
        $this->activiteHorsProjetService->create(
            $request->safe()->except(['participants', 'fichier_rapport', 'images']),
            $request->validated('participants') ?? [],
            $request->file('fichier_rapport'),
            $request->file('images')
        );

        return redirect()->route('activitehorsprojet.create')->with('message', 'Activité hors-projet bien enregistrée...');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ActiviteHorsProjet  $activitehorsprojet
     * @return \Illuminate\Http\Response
     */
    public function show(ActiviteHorsProjet $activitehorsprojet)
    {
        // Le legacy vérifiait "activite_hors_projet","create" ici au lieu de
        // "read" - un utilisateur avec seulement le droit de lecture ne
        // pouvait pas visualiser l'activité. Corrigé.
        if (! Auth::user()->hasPermission('activite_hors_projet', 'read')) {
            abort(403);
        }

        $activitehorsprojet->load(['president', 'participants', 'accord']);

        return view('admin.activites_hors_projet.show-act-hor-projet', [
            'activiteHorsProjet' => $activitehorsprojet,
            'list_partcipants' => $activitehorsprojet->participants,
            'president' => $activitehorsprojet->president,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ActiviteHorsProjet  $activitehorsprojet
     * @return \Illuminate\Http\Response
     */
    public function edit(ActiviteHorsProjet $activitehorsprojet)
    {
        if (! Auth::user()->can('update', $activitehorsprojet)) {
            abort(403);
        }

        $activitehorsprojet->load('participants');
        $all_accords = Accord::orderBy('intitule')->get();
        $all_participants = Participants::orderBy('nom_complet')->get();

        return view('admin.activites_hors_projet.create-activites-hors-projet', [
            'activiteHorsProjet' => $activitehorsprojet, 'all_accords' => $all_accords, 'all_participants' => $all_participants,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Admin\Projets\ActiviteHorsProjetRequest  $request
     * @param  \App\Models\ActiviteHorsProjet  $activitehorsprojet
     * @return \Illuminate\Http\Response
     */
    public function update(ActiviteHorsProjetRequest $request, ActiviteHorsProjet $activitehorsprojet)
    {
        $this->activiteHorsProjetService->update(
            $activitehorsprojet,
            $request->safe()->except(['participants', 'fichier_rapport', 'images']),
            $request->validated('participants') ?? [],
            $request->file('fichier_rapport'),
            $request->file('images')
        );

        return redirect()->route('activitehorsprojet.create')->with('message', 'Activité hors-projet bien mise à jour...');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ActiviteHorsProjet  $activitehorsprojet
     * @return \Illuminate\Http\Response
     */
    public function destroy(ActiviteHorsProjet $activitehorsprojet)
    {
        if (! Auth::user()->can('delete', $activitehorsprojet)) {
            abort(403);
        }

        $this->activiteHorsProjetService->delete($activitehorsprojet);

        return response()->json(['code_erreur' => 0]);
    }
}
