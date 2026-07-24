<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\EnseignantsInternationaux;
use App\Http\Requests\EnregistrerEnseignantInterRequest;
use App\Http\Requests\ModifierEnseignantInternationauxRequest;
use App\Models\Pays;
use App\Models\StructureAffilieePartenaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnseignantsInternationauxController extends Controller
{
    //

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
        if (!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }


        $list_enseignants = EnseignantsInternationaux::with("paysEnseignant","structureaffilieEnseignant")->get();

        return view("admin.enseignant.index-enseignant",compact("list_enseignants"));
    }



     /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!Auth::user()->isAuthorized("enseignant_inter","create")){

            abort(403);
        }

        $enseignant = new EnseignantsInternationaux();
        $all_pays = Pays::orderBy("nom_pays","asc")->get();
        $list_structureaff = StructureAffilieePartenaire::orderBy("sigle","asc")->get();
        return view("admin.enseignant.create-enseignant", compact("all_pays", "enseignant","list_structureaff"));

    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EnregistrerEnseignantInterRequest $request)
    {
        if (!Auth::user()->isAuthorized("enseignant_inter","create")){

            abort(403);
        }

        $enseignant = EnseignantsInternationaux::create($request->all());

        return redirect()->route("enseignant.create")->with("message","Enseignant bien enregistré...");
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\EnseignantsInternationaux  $enseignant
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (!Auth::user()->isAuthorized("enseignant_inter","read")){

            abort(403);
        }

        $enseignant =EnseignantsInternationaux::find($id);
        $pays = $enseignant->paysEnseignant()->get();
        $ecole = $enseignant->structureaffilieEnseignant()->get();
       return view("admin.enseignant.show-enseignant", compact("enseignant","pays","ecole"));


    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\EtudiantsInternationaux  $etudiantsInternationaux
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!Auth::user()->isAuthorized("enseignant_inter","edit")){

            abort(403);
        }

        $enseignant =EnseignantsInternationaux::find($id);
        $all_pays = Pays::orderBy("nom_pays","desc")->get();
       $list_structureaff = StructureAffilieePartenaire::orderBy("sigle","asc")->get();
        return view("admin.enseignant.create-enseignant", compact("all_pays","enseignant","list_structureaff"));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\EnseignantsInternationaux  $enseignant
     * @return \Illuminate\Http\Response
     */
    public function update(ModifierEnseignantInternationauxRequest $request,$id)
    {
        if (!Auth::user()->isAuthorized("enseignant_inter","edit")){

            abort(403);
        }

        $enseignant = EnseignantsInternationaux::find($id);
        $enseignant->update($request->all());
        return redirect()->route("enseignant.create")->with("message","Enseignant bien mis à jour...");



    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\EnseignantsInternationaux  $enseignant
     * @return \Illuminate\Http\Response
     */
    public function destroy(EnseignantsInternationaux $enseignant)
    {
        //
    }



}
