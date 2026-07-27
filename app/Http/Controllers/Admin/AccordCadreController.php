<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AccordType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Accords\AccordCadreRequest;
use App\Models\Accord;
use App\Models\NatureAccord;
use App\Models\Partenaire;
use App\Services\AccordService;
use Illuminate\Support\Facades\Auth;

/**
 * Même modèle/Service/Policy qu'AccordCooperationController (Accord.type
 * discrimine). Le polymorphisme pays/partenaire de l'ancien identifiant_partie/
 * type_partie disparaît : un partenaire "pays" est simplement un Partenaire de
 * categorie_institution=partenaire_etranger (Phase 3 §3), même sélecteur que
 * pour un accord de coopération.
 */
class AccordCadreController extends Controller
{
    public function __construct(private AccordService $accordService)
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
        if (! Auth::user()->hasPermission('accord_cadre', 'read')) {
            abort(403);
        }

        $list_accord_cadre = Accord::with(['partenairePrincipal', 'partenaires', 'natures'])
            ->where('type', AccordType::Cadre)
            ->orderBy('date_signature', 'desc')
            ->get();

        return view('admin.accord-cadre.index-accord-cadre', compact('list_accord_cadre'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (! Auth::user()->can('create', [Accord::class, AccordType::Cadre])) {
            abort(403);
        }

        $accord = new Accord();
        $list_partenaires = Partenaire::with('pays')->orderBy('intitule')->get();
        $list_natures_accords = NatureAccord::where('active', true)->orderBy('intitule_nature')->get();

        return view('admin.accord-cadre.create-accord-cadre', compact('accord', 'list_partenaires', 'list_natures_accords'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AccordCadreRequest $request)
    {
        $this->accordService->create(
            AccordType::Cadre,
            $request->accordData(),
            $request->validated('partenaires') ?? [],
            $request->validated('natures') ?? [],
            [],
            $request->file('document'),
            Auth::id()
        );

        return redirect()->route('accord-cadre.create')->with('message', 'Accord-cadre bien enregistré...');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Accord  $accord_cadre
     * @return \Illuminate\Http\Response
     */
    public function show(Accord $accord_cadre)
    {
        abort_unless($accord_cadre->type === AccordType::Cadre, 404);

        if (! Auth::user()->hasPermission('accord_cadre', 'read')) {
            abort(403);
        }

        $accord_cadre->load(['partenairePrincipal.pays', 'partenaires', 'natures', 'accordsEnfants', 'createur']);

        return view('admin.accord-cadre.show-accord-cadre', ['accordCadre' => $accord_cadre]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Accord  $accord_cadre
     * @return \Illuminate\Http\Response
     */
    public function edit(Accord $accord_cadre)
    {
        abort_unless($accord_cadre->type === AccordType::Cadre, 404);

        if (! Auth::user()->can('update', $accord_cadre)) {
            abort(403);
        }

        $accord_cadre->load(['partenaires', 'natures']);

        $accord = $accord_cadre;
        $list_partenaires = Partenaire::with('pays')->orderBy('intitule')->get();
        $list_natures_accords = NatureAccord::where('active', true)->orderBy('intitule_nature')->get();

        return view('admin.accord-cadre.create-accord-cadre', compact('accord', 'list_partenaires', 'list_natures_accords'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Accord  $accord_cadre
     * @return \Illuminate\Http\Response
     */
    public function update(AccordCadreRequest $request, Accord $accord_cadre)
    {
        abort_unless($accord_cadre->type === AccordType::Cadre, 404);

        $this->accordService->update(
            $accord_cadre,
            $request->accordData(),
            $request->validated('partenaires') ?? [],
            $request->validated('natures') ?? [],
            [],
            $request->file('document')
        );

        return redirect()->route('accord-cadre.create')->with('message', 'Accord-cadre bien mis à jour...');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Accord  $accord_cadre
     * @return \Illuminate\Http\Response
     */
    public function destroy(Accord $accord_cadre)
    {
        abort_unless($accord_cadre->type === AccordType::Cadre, 404);

        if (! Auth::user()->can('delete', $accord_cadre)) {
            abort(403);
        }

        $this->accordService->delete($accord_cadre);

        // Appelé en AJAX depuis la liste (javascript_accord_cadre.js) : réponse
        // JSON, pas de redirection.
        return response()->json(['code_erreur' => 0]);
    }
}
