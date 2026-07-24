<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\EnregistrerEtudiantInterRequest;
use App\Http\Requests\ModierEtudiantInterRequest;
use App\Models\EtudiantsInternationaux;
use App\Models\Pays;
use App\Models\StructureAffilieePartenaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EtudiantsInternationauxController extends Controller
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
        if (!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }


        $list_etudiants = EtudiantsInternationaux::with("paysetu","structureaffilieetu")->get();

        return view("admin.etudiant.index-etudiant",compact("list_etudiants"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!Auth::user()->isAuthorized("etudiant_inter","create")){

            abort(403);
        }

        $etudiantsInternationaux = new EtudiantsInternationaux;
        $all_pays = Pays::orderBy("nom_pays","asc")->get();
        $list_structureaff = StructureAffilieePartenaire::orderBy("sigle","asc")->get();
        return view("admin.etudiant.create-etudiant", compact("all_pays", "etudiantsInternationaux","list_structureaff"));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EnregistrerEtudiantInterRequest $request)
    {
        if (!Auth::user()->isAuthorized("etudiant_inter","create")){

            abort(403);
        }

        $etudiant = EtudiantsInternationaux::create($request->all());

        return redirect()->route("etudiant.create")->with("message","Etudiant bien enregistré...");
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\EtudiantsInternationaux  $etudiantsInternationaux
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (!Auth::user()->isAuthorized("etudiant_inter","read")){

            abort(403);
        }

        $etudiantsInternationaux =EtudiantsInternationaux::find($id);
        $pays = $etudiantsInternationaux->paysetu()->get();
        $ecole = $etudiantsInternationaux->structureaffilieetu()->get();
       return view("admin.etudiant.show-etudiant", compact("etudiantsInternationaux","pays","ecole"));


    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\EtudiantsInternationaux  $etudiantsInternationaux
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!Auth::user()->isAuthorized("etudiant_inter","edit")){

            abort(403);
        }

        $etudiantsInternationaux =EtudiantsInternationaux::find($id);
        $all_pays = Pays::orderBy("nom_pays","desc")->get();
       $list_structureaff = StructureAffilieePartenaire::orderBy("sigle","asc")->get();
        return view("admin.etudiant.create-etudiant", compact("all_pays","etudiantsInternationaux","list_structureaff"));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\EtudiantsInternationaux  $etudiantsInternationaux
     * @return \Illuminate\Http\Response
     */
    public function update(ModierEtudiantInterRequest $request,$id)
    {
        if (!Auth::user()->isAuthorized("etudiant_inter","edit")){

            abort(403);
        }

        $etudiantsInternationaux = EtudiantsInternationaux::find($id);
        $etudiantsInternationaux->update($request->all());
        return redirect()->route("etudiant.create")->with("message","Etudiant bien mis à jour...");



    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\EtudiantsInternationaux  $etudiantsInternationaux
     * @return \Illuminate\Http\Response
     */
    public function destroy(EtudiantsInternationaux $etudiantsInternationaux)
    {
        //
    }
}
