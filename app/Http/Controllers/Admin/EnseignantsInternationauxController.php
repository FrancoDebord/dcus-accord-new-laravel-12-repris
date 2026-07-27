<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TypeIndividuMobilite;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Projets\EnseignantInterRequest;
use App\Models\IndividuMobilite;
use App\Models\Partenaire;
use App\Models\Pays;
use App\Services\IndividuMobiliteService;
use Illuminate\Support\Facades\Auth;

/**
 * Même modèle fusionné IndividuMobilite qu'EtudiantsInternationauxController
 * (Phase 3 §6, discriminant type_individu) - même Service/Policy.
 */
class EnseignantsInternationauxController extends Controller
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

        $list_enseignants = IndividuMobilite::with(['pays', 'partenaire'])
            ->where('type_individu', TypeIndividuMobilite::Enseignant)
            ->get();

        return view('admin.enseignant.index-enseignant', compact('list_enseignants'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (! Auth::user()->can('create', [IndividuMobilite::class, TypeIndividuMobilite::Enseignant])) {
            abort(403);
        }

        $enseignantsInternationaux = new IndividuMobilite();
        $all_pays = Pays::orderBy('nom_pays', 'asc')->get();
        $list_partenaires = Partenaire::orderBy('intitule')->get();

        return view('admin.enseignant.create-enseignant', compact('all_pays', 'enseignantsInternationaux', 'list_partenaires'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\Admin\Projets\EnseignantInterRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EnseignantInterRequest $request)
    {
        $this->individuMobiliteService->create(TypeIndividuMobilite::Enseignant, $request->validated());

        return redirect()->route('enseignant.create')->with('message', 'Enseignant bien enregistré...');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\IndividuMobilite  $enseignant
     * @return \Illuminate\Http\Response
     */
    public function show(IndividuMobilite $enseignant)
    {
        abort_unless($enseignant->type_individu === TypeIndividuMobilite::Enseignant, 404);

        if (! Auth::user()->hasPermission('enseignant_inter', 'read')) {
            abort(403);
        }

        $enseignant->load(['pays', 'partenaire']);

        return view('admin.enseignant.show-enseignant', ['enseignantsInternationaux' => $enseignant]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\IndividuMobilite  $enseignant
     * @return \Illuminate\Http\Response
     */
    public function edit(IndividuMobilite $enseignant)
    {
        abort_unless($enseignant->type_individu === TypeIndividuMobilite::Enseignant, 404);

        if (! Auth::user()->can('update', $enseignant)) {
            abort(403);
        }

        $all_pays = Pays::orderBy('nom_pays', 'asc')->get();
        $list_partenaires = Partenaire::orderBy('intitule')->get();

        return view('admin.enseignant.create-enseignant', [
            'enseignantsInternationaux' => $enseignant, 'all_pays' => $all_pays, 'list_partenaires' => $list_partenaires,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Admin\Projets\EnseignantInterRequest  $request
     * @param  \App\Models\IndividuMobilite  $enseignant
     * @return \Illuminate\Http\Response
     */
    public function update(EnseignantInterRequest $request, IndividuMobilite $enseignant)
    {
        abort_unless($enseignant->type_individu === TypeIndividuMobilite::Enseignant, 404);

        $this->individuMobiliteService->update($enseignant, $request->validated());

        return redirect()->route('enseignant.create')->with('message', 'Enseignant bien mis à jour...');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\IndividuMobilite  $enseignant
     * @return \Illuminate\Http\Response
     */
    public function destroy(IndividuMobilite $enseignant)
    {
        abort_unless($enseignant->type_individu === TypeIndividuMobilite::Enseignant, 404);

        if (! Auth::user()->can('delete', $enseignant)) {
            abort(403);
        }

        $this->individuMobiliteService->delete($enseignant);

        return response()->json(['code_erreur' => 0]);
    }
}
