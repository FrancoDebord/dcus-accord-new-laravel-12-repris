<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AccordType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Accords\AccordCooperationRequest;
use App\Models\Accord;
use App\Models\EtapeAccord;
use App\Models\NatureAccord;
use App\Models\Partenaire;
use App\Services\AccordService;
use Illuminate\Support\Facades\Auth;

class AccordCooperationController extends Controller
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
        if (! Auth::user()->hasPermission('accord_cooperation', 'read')) {
            abort(403);
        }

        $user = Auth::user();

        $list_accord_cooperation = Accord::with(['partenairePrincipal', 'partenaires', 'natures', 'etapes'])
            ->where('type', AccordType::Cooperation)
            ->when(! $user->scope_global, function ($query) use ($user) {
                $visibleIds = $user->visiblePartenaireIds();
                $query->where(function ($q) use ($visibleIds) {
                    $q->whereIn('partenaire_principal_id', $visibleIds)
                        ->orWhereHas('partenaires', fn ($q2) => $q2->whereIn('partenaires.id', $visibleIds));
                });
            })
            ->orderBy('date_signature', 'desc')
            ->get();

        return view('admin.accord-cooperation.index-accord-cooperation', compact('list_accord_cooperation'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (! Auth::user()->can('create', [Accord::class, AccordType::Cooperation])) {
            abort(403);
        }

        $accord = new Accord();
        $list_accords_cadres = Accord::where('type', AccordType::Cadre)->orderBy('intitule')->get();
        $list_partenaires = Partenaire::with('pays')->orderBy('intitule')->get();
        $list_natures_accords = NatureAccord::where('active', true)->orderBy('intitule_nature')->get();
        $all_etapes_accords = EtapeAccord::orderBy('intitule')->get();

        return view('admin.accord-cooperation.create-accord-cooperation', compact(
            'accord', 'list_accords_cadres', 'list_partenaires', 'list_natures_accords', 'all_etapes_accords'
        ));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AccordCooperationRequest $request)
    {
        $this->accordService->create(
            AccordType::Cooperation,
            $request->accordData(),
            $request->validated('partenaires') ?? [],
            $request->validated('natures') ?? [],
            $request->validated('etapes') ?? [],
            $request->file('document'),
            Auth::id()
        );

        return redirect()->route('accord-cooperation.create')->with('message', 'Accord de coopération bien enregistré...');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Accord  $accord_cooperation
     * @return \Illuminate\Http\Response
     */
    public function show(Accord $accord_cooperation)
    {
        abort_unless($accord_cooperation->type === AccordType::Cooperation, 404);

        if (! Auth::user()->hasPermission('accord_cooperation', 'read')) {
            abort(403);
        }

        $accord_cooperation->load([
            'partenairePrincipal.pays', 'partenaires', 'natures', 'etapes',
            'accordParent', 'accordsEnfants', 'createur', 'projets',
        ]);

        return view('admin.accord-cooperation.show-accord-cooperation', [
            'accordCooperation' => $accord_cooperation,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Accord  $accord_cooperation
     * @return \Illuminate\Http\Response
     */
    public function edit(Accord $accord_cooperation)
    {
        abort_unless($accord_cooperation->type === AccordType::Cooperation, 404);

        if (! Auth::user()->can('update', $accord_cooperation)) {
            abort(403);
        }

        $accord_cooperation->load(['partenaires', 'natures', 'etapes']);

        $accord = $accord_cooperation;
        $list_accords_cadres = Accord::where('type', AccordType::Cadre)->orderBy('intitule')->get();
        $list_partenaires = Partenaire::with('pays')->orderBy('intitule')->get();
        $list_natures_accords = NatureAccord::where('active', true)->orderBy('intitule_nature')->get();
        $all_etapes_accords = EtapeAccord::orderBy('intitule')->get();

        return view('admin.accord-cooperation.create-accord-cooperation', compact(
            'accord', 'list_accords_cadres', 'list_partenaires', 'list_natures_accords', 'all_etapes_accords'
        ));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Accord  $accord_cooperation
     * @return \Illuminate\Http\Response
     */
    public function update(AccordCooperationRequest $request, Accord $accord_cooperation)
    {
        abort_unless($accord_cooperation->type === AccordType::Cooperation, 404);

        $this->accordService->update(
            $accord_cooperation,
            $request->accordData(),
            $request->validated('partenaires') ?? [],
            $request->validated('natures') ?? [],
            $request->validated('etapes') ?? [],
            $request->file('document')
        );

        return redirect()->route('accord-cooperation.create')->with('message', 'Accord de coopération bien mis à jour...');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Accord  $accord_cooperation
     * @return \Illuminate\Http\Response
     */
    public function destroy(Accord $accord_cooperation)
    {
        abort_unless($accord_cooperation->type === AccordType::Cooperation, 404);

        if (! Auth::user()->can('delete', $accord_cooperation)) {
            abort(403);
        }

        $this->accordService->delete($accord_cooperation);

        // Appelé en AJAX depuis la liste (javascript_admin.js) : réponse JSON,
        // pas de redirection (que jQuery ne pourrait pas interpréter comme du JSON).
        return response()->json(['code_erreur' => 0]);
    }
}
