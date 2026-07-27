<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TypeIndividuMobilite;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Projets\EtudiantInterRequest;
use App\Models\IndividuMobilite;
use App\Models\Partenaire;
use App\Models\Pays;
use App\Services\IndividuMobiliteService;
use Illuminate\Support\Facades\Auth;

/**
 * Même modèle fusionné IndividuMobilite qu'EnseignantsInternationauxController
 * (Phase 3 §6, discriminant type_individu) - même Service/Policy, comme
 * AccordCooperationController/AccordCadreController.
 */
class EtudiantsInternationauxController extends Controller
{
    public function __construct(private IndividuMobiliteService $individuMobiliteService)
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

        $list_etudiants = IndividuMobilite::with(['pays', 'partenaire'])
            ->where('type_individu', TypeIndividuMobilite::Etudiant)
            ->get();

        return view('admin.etudiant.index-etudiant', compact('list_etudiants'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (! Auth::user()->can('create', [IndividuMobilite::class, TypeIndividuMobilite::Etudiant])) {
            abort(403);
        }

        $etudiantsInternationaux = new IndividuMobilite();
        $all_pays = Pays::orderBy('nom_pays', 'asc')->get();
        $list_partenaires = Partenaire::orderBy('intitule')->get();

        return view('admin.etudiant.create-etudiant', compact('all_pays', 'etudiantsInternationaux', 'list_partenaires'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\Admin\Projets\EtudiantInterRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EtudiantInterRequest $request)
    {
        $this->individuMobiliteService->create(TypeIndividuMobilite::Etudiant, $request->validated());

        return redirect()->route('etudiant.create')->with('message', 'Etudiant bien enregistré...');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\IndividuMobilite  $etudiant
     * @return \Illuminate\Http\Response
     */
    public function show(IndividuMobilite $etudiant)
    {
        abort_unless($etudiant->type_individu === TypeIndividuMobilite::Etudiant, 404);

        if (! Auth::user()->hasPermission('etudiant_inter', 'read')) {
            abort(403);
        }

        $etudiant->load(['pays', 'partenaire']);

        return view('admin.etudiant.show-etudiant', ['etudiantsInternationaux' => $etudiant]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\IndividuMobilite  $etudiant
     * @return \Illuminate\Http\Response
     */
    public function edit(IndividuMobilite $etudiant)
    {
        abort_unless($etudiant->type_individu === TypeIndividuMobilite::Etudiant, 404);

        if (! Auth::user()->can('update', $etudiant)) {
            abort(403);
        }

        $all_pays = Pays::orderBy('nom_pays', 'asc')->get();
        $list_partenaires = Partenaire::orderBy('intitule')->get();

        return view('admin.etudiant.create-etudiant', [
            'etudiantsInternationaux' => $etudiant, 'all_pays' => $all_pays, 'list_partenaires' => $list_partenaires,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Admin\Projets\EtudiantInterRequest  $request
     * @param  \App\Models\IndividuMobilite  $etudiant
     * @return \Illuminate\Http\Response
     */
    public function update(EtudiantInterRequest $request, IndividuMobilite $etudiant)
    {
        abort_unless($etudiant->type_individu === TypeIndividuMobilite::Etudiant, 404);

        $this->individuMobiliteService->update($etudiant, $request->validated());

        return redirect()->route('etudiant.create')->with('message', 'Etudiant bien mis à jour...');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\IndividuMobilite  $etudiant
     * @return \Illuminate\Http\Response
     */
    public function destroy(IndividuMobilite $etudiant)
    {
        abort_unless($etudiant->type_individu === TypeIndividuMobilite::Etudiant, 404);

        if (! Auth::user()->can('delete', $etudiant)) {
            abort(403);
        }

        $this->individuMobiliteService->delete($etudiant);

        return response()->json(['code_erreur' => 0]);
    }
}
