<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\EnregistrerBesoinunivRequest;
use App\Http\Requests\ModifierBesoinUnivRequest;
use App\Models\BesoinUniversite;
use App\Models\Partenaire;
use App\Models\StructureAffilieePartenaire;
use Illuminate\Http\Request;

class BesoinUniversiteController extends Controller
{
    public function __construct()
    {
        $this->middleware("auth");
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $list_besoinUniv = BesoinUniversite::with("partenaire")->get();
        // dd($list_besoinUniv);
        return view("admin.besoinUniversite.index-besoinUniversite", compact("list_besoinUniv"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $besoinuniv = new BesoinUniversite();

        $all_partenaires = Partenaire::orderBy("sigle","asc")
        ->join("pays","partenaires.pays_id","=","pays.id")
        ->where("nom_pays","Bénin")
        ->where("type_partenaire","Université")
        ->get();
        // $all_structures_affilies = StructureAffilieePartenaire::order


        return view("admin.besoins.create-besoins", compact("besoinuniv", "all_partenaires"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EnregistrerBesoinunivRequest $request)
    {
        $besoinUniversite = BesoinUniversite::create($request->all());
        return redirect()->route("besoinUniv.create")->with("message","Besoin universitaire bien enregistré...");

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\BesoinUniversite  $besoinUniversite
     * @return \Illuminate\Http\Response
     */
    public function show(BesoinUniversite $besoinUniversite)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BesoinUniversite  $besoinUniversite
     * @return \Illuminate\Http\Response
     */
    public function edit( $id)
    {
        $besoinuniv= BesoinUniversite::find($id);
        $all_partenaires = Partenaire::orderBy("sigle","asc")->get();

        return view("admin.besoinUniversite.create-besoinUniversite", compact("besoinuniv", "all_partenaires"));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\BesoinUniversite  $besoinUniversite
     * @return \Illuminate\Http\Response
     */
    public function update(ModifierBesoinUnivRequest $request, $id)
    {
        $besoinuniv= BesoinUniversite::find($id);
        $besoinuniv->update($request->all());
        return redirect()->route("besoinUniv.create")->with("message","Besoin universitaire bien mis à jour...");


    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BesoinUniversite  $besoinUniversite
     * @return \Illuminate\Http\Response
     */
    public function destroy(BesoinUniversite $besoinUniversite)
    {
        //
    }
}
