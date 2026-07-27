<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Projets\ProjetRequest;
use App\Models\ActionProjet;
use App\Models\ActiviteActionProjet;
use App\Models\Accord;
use App\Models\ArrimageOdd;
use App\Models\ArrimagePnd;
use App\Models\Axe;
use App\Models\ObjectifPlanStrategiqueStructure;
use App\Models\OrganeTutelle;
use App\Models\Partenaire;
use App\Models\Pilier;
use App\Models\Projet;
use App\Models\SecteurActiviteProjet;
use App\Models\TacheActivite;
use App\Services\ProjetService;
use Illuminate\Support\Facades\Auth;

class ProjetController extends Controller
{
    public function __construct(private ProjetService $projetService)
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

        $user = Auth::user();

        $list_projets = Projet::with(['accord', 'pilier', 'axe'])
            ->when(! $user->scope_global, function ($query) use ($user) {
                $visibleIds = $user->visiblePartenaireIds();
                $query->whereHas('accord', function ($q) use ($visibleIds) {
                    $q->whereIn('partenaire_principal_id', $visibleIds)
                        ->orWhereHas('partenaires', fn ($q2) => $q2->whereIn('partenaires.id', $visibleIds));
                });
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.projet.index-projet', compact('list_projets'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (! Auth::user()->can('create', Projet::class)) {
            abort(403);
        }

        $projet = new Projet();

        return view('admin.projet.create-projet', $this->referenceLists($projet));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ProjetRequest $request)
    {
        $this->projetService->create(
            $request->projetData(),
            $request->validated('objectifs') ?? [],
            $request->validated('resultats') ?? [],
            $request->validated('zones') ?? [],
            $request->validated('beneficiaires') ?? [],
            $request->validated('repartition_couts') ?? [],
            Auth::id()
        );

        return redirect()->route('projet.create')->with('message', 'Projet bien enregistré...');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Projet  $projet
     * @return \Illuminate\Http\Response
     */
    public function show(Projet $projet)
    {
        if (! Auth::user()->hasPermission('projet', 'read')) {
            abort(403);
        }

        $projet->load([
            'accord', 'pilier', 'axe', 'secteurActiviteProjet', 'organeTutelle', 'arrimageOdd', 'arrimagePnd',
            'objectifPlanStrategiqueStructure', 'createur', 'objectifsSpecifiques', 'resultatsAttendus',
            'repartitionCouts.partenaire', 'beneficiaires', 'zones',
        ]);

        $objectifIds = $projet->objectifsSpecifiques->pluck('id');
        $count_actions = ActionProjet::whereIn('objectif_specifique_id', $objectifIds)->count();
        $count_activites = ActiviteActionProjet::whereHas(
            'action',
            fn ($q) => $q->whereIn('objectif_specifique_id', $objectifIds)
        )->count();
        $count_taches = TacheActivite::whereHas(
            'activite.action',
            fn ($q) => $q->whereIn('objectif_specifique_id', $objectifIds)
        )->count();

        return view('admin.projet.show-projet', compact('projet', 'count_actions', 'count_activites', 'count_taches'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Projet  $projet
     * @return \Illuminate\Http\Response
     */
    public function edit(Projet $projet)
    {
        if (! Auth::user()->can('update', $projet)) {
            abort(403);
        }

        $projet->load(['objectifsSpecifiques', 'resultatsAttendus', 'zones', 'beneficiaires', 'repartitionCouts']);

        return view('admin.projet.create-projet', $this->referenceLists($projet));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Projet  $projet
     * @return \Illuminate\Http\Response
     */
    public function update(ProjetRequest $request, Projet $projet)
    {
        $this->projetService->update(
            $projet,
            $request->projetData(),
            $request->validated('objectifs') ?? [],
            $request->validated('resultats') ?? [],
            $request->validated('zones') ?? [],
            $request->validated('beneficiaires') ?? [],
            $request->validated('repartition_couts') ?? []
        );

        return redirect()->route('projet.create')->with('message', 'Projet bien mis à jour...');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Projet  $projet
     * @return \Illuminate\Http\Response
     */
    public function destroy(Projet $projet)
    {
        if (! Auth::user()->can('delete', $projet)) {
            abort(403);
        }

        $this->projetService->delete($projet);

        return response()->json(['code_erreur' => 0]);
    }

    private function referenceLists(Projet $projet): array
    {
        $user = Auth::user();

        $list_accords = Accord::with('partenairePrincipal')
            ->when(! $user->scope_global, function ($query) use ($user) {
                $visibleIds = $user->visiblePartenaireIds();
                $query->whereIn('partenaire_principal_id', $visibleIds);
            })
            ->orderBy('intitule')
            ->get();

        return [
            'projet' => $projet,
            'list_accords' => $list_accords,
            'list_piliers' => Pilier::where('active', true)->orderBy('intitule_pilier')->get(),
            'list_axes' => Axe::where('active', true)->orderBy('intitule_axe')->get(),
            'list_secteurs' => SecteurActiviteProjet::where('active', true)->orderBy('intitule_secteur')->get(),
            'list_organes' => OrganeTutelle::where('active', true)->orderBy('intitule_organe')->get(),
            'list_odd' => ArrimageOdd::where('active', true)->orderBy('intitule_objectif')->get(),
            'list_pnd' => ArrimagePnd::where('active', true)->orderBy('intitule_objectif')->get(),
            'list_objectifs_strategiques' => ObjectifPlanStrategiqueStructure::where('active', true)->orderBy('intitule_objectif')->get(),
            'list_partenaires' => Partenaire::orderBy('intitule')->get(),
            // Le référentiel villages est vide en production (0 ligne) : seuls
            // départements/communes/arrondissements sont exposés au formulaire.
            'list_departements' => \App\Models\Departement::orderBy('nom_departement')->get(),
            'list_communes' => \App\Models\Commune::orderBy('nom_commune')->get(),
            'list_arrondissements' => \App\Models\Arrondissement::orderBy('nom_arrondissement')->get(),
        ];
    }
}
