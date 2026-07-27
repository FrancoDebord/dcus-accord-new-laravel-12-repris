<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Partenaires\EnregistrerPartenaireRequest;
use App\Http\Requests\Admin\Partenaires\ModifierPartenaireRequest;
use App\Models\Partenaire;
use App\Models\Pays;
use App\Services\PartenaireService;
use Illuminate\Support\Facades\Auth;

class PartenaireController extends Controller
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

        $list_partenaires = Partenaire::with('pays')->get();

        return view('admin.partenaire.index-partenaire', compact('list_partenaires'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (! Auth::user()->can('create', Partenaire::class)) {
            abort(403);
        }

        $partenaire = new Partenaire();

        $all_pays = Pays::orderBy('nom_pays', 'desc')->get();

        $all_partenaires = Partenaire::orderBy('intitule')->get();

        return view('admin.partenaire.create-partenaire', compact('all_pays', 'partenaire', 'all_partenaires'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EnregistrerPartenaireRequest $request)
    {
        $this->partenaireService->create(
            $request->validated(),
            $request->file('logo_image'),
            Auth::id()
        );

        return redirect()->route('partenaire.create')->with('message', 'Partenaire bien enregistré...');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Partenaire  $partenaire
     * @return \Illuminate\Http\Response
     */
    public function show(Partenaire $partenaire)
    {
        if (! Auth::user()->hasPermission('partenaires', 'read')) {
            abort(403);
        }

        $partenaire->load('pays');

        $list_structures_affiliees = $partenaire->structuresAffiliees()->get();

        $accords_impliques = $partenaire->accords()->paginate(8);

        return view('admin.partenaire.show-partenaire', compact('partenaire', 'list_structures_affiliees', 'accords_impliques'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Partenaire  $partenaire
     * @return \Illuminate\Http\Response
     */
    public function edit(Partenaire $partenaire)
    {
        if (! Auth::user()->can('update', $partenaire)) {
            abort(403);
        }

        $all_pays = Pays::orderBy('nom_pays', 'desc')->get();

        $all_partenaires = Partenaire::where('id', '!=', $partenaire->id)->orderBy('intitule')->get();

        return view('admin.partenaire.create-partenaire', compact('all_pays', 'partenaire', 'all_partenaires'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Partenaire  $partenaire
     * @return \Illuminate\Http\Response
     */
    public function update(ModifierPartenaireRequest $request, Partenaire $partenaire)
    {
        $this->partenaireService->update($partenaire, $request->validated(), $request->file('logo_image'));

        return redirect()->route('partenaire.create')->with('message', 'Partenaire bien mis à jour...');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Partenaire  $partenaire
     * @return \Illuminate\Http\Response
     */
    public function destroy(Partenaire $partenaire)
    {
        // Suppression réellement effectuée par la route AJAX dédiée
        // (Admin\RequeteAjaxAdminController@softDeletePartenaire), pas par
        // cette méthode resource - inchangé par rapport à l'existant.
    }
}
