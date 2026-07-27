<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Partenaires\StructureAffilieePartenaireRequest;
use App\Models\Partenaire;
use App\Services\PartenaireService;
use Illuminate\Support\Facades\Auth;

/**
 * Gère les "structures affiliées" (Phase 3 §2) : ce sont des Partenaire dont
 * partenaire_parent_id est renseigné - table fusionnée dans partenaires, mais
 * contrôleur, routes et permission RBAC ("structure_affiliee_partenaire")
 * conservés séparés pour ne rien casser des URLs et droits déjà attribués.
 */
class StructureAffilieePartenaireController extends Controller
{
    public function __construct(private PartenaireService $partenaireService)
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

        $all_structures_affiliees = Partenaire::whereNotNull('partenaire_parent_id')->with('parent')->get();

        return view('admin.structure-partenaire.index-structure-partenaire', compact('all_structures_affiliees'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (! Auth::user()->hasPermission('structure_affiliee_partenaire', 'create')) {
            abort(403);
        }

        $structureAffilieePartenaire = new Partenaire();

        $list_partenaires = Partenaire::whereNull('partenaire_parent_id')->orderBy('intitule')->get();

        return view('admin.structure-partenaire.create-structure-partenaire', compact('structureAffilieePartenaire', 'list_partenaires'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StructureAffilieePartenaireRequest $request)
    {
        $parent = Partenaire::findOrFail($request->validated('partenaire_parent_id'));

        $this->partenaireService->createStructureAffiliee($request->validated(), $parent, Auth::id());

        return redirect()->route('structure-partenaire.create')->with('message', 'Structure bien enregistrée');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Partenaire  $structure_partenaire
     * @return \Illuminate\Http\Response
     */
    public function show(Partenaire $structure_partenaire)
    {
        if (! Auth::user()->hasPermission('structure_affiliee_partenaire', 'read')) {
            abort(403);
        }

        $structure_partenaire->load('parent');

        $list_accords_beneficies = $structure_partenaire->accords()->paginate(8);

        return view('admin.structure-partenaire.show-structure-partenaire', [
            'structureAffilieePartenaire' => $structure_partenaire,
            'list_accords_beneficies' => $list_accords_beneficies,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Partenaire  $structure_partenaire
     * @return \Illuminate\Http\Response
     */
    public function edit(Partenaire $structure_partenaire)
    {
        if (! Auth::user()->hasPermission('structure_affiliee_partenaire', 'edit')
            || ! Auth::user()->peutGererPartenaire($structure_partenaire)) {
            abort(403);
        }

        $list_partenaires = Partenaire::whereNull('partenaire_parent_id')->orderBy('intitule')->get();

        return view('admin.structure-partenaire.create-structure-partenaire', [
            'structureAffilieePartenaire' => $structure_partenaire,
            'list_partenaires' => $list_partenaires,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Partenaire  $structure_partenaire
     * @return \Illuminate\Http\Response
     */
    public function update(StructureAffilieePartenaireRequest $request, Partenaire $structure_partenaire)
    {
        $nouveauParent = Partenaire::findOrFail($request->validated('partenaire_parent_id'));

        $this->partenaireService->updateStructureAffiliee($structure_partenaire, $request->validated(), $nouveauParent);

        return redirect()->route('structure-partenaire.create')->with('message', 'Structure bien mise à jour...');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Partenaire  $structure_partenaire
     * @return \Illuminate\Http\Response
     */
    public function destroy(Partenaire $structure_partenaire)
    {
        //
    }
}
