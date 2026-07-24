<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\EnregistrerPartenaireRequest;
use App\Http\Requests\ModifierPartenaireRequest;
use App\Models\Partenaire;
use App\Models\Pays;
use App\Models\StructureAffilieePartenaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\Console\Input\Input;

class PartenaireController extends Controller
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
        
        $list_partenaires = Partenaire::with("pays")->get();

        return view("admin.partenaire.index-partenaire",compact("list_partenaires"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!Auth::user()->isAuthorized("partenaires","create")){

            abort(403);
        }


        $partenaire = new Partenaire();

        $all_pays = Pays::orderBy("nom_pays","desc")->get();

        $all_partenaires = Partenaire::orderBy("nom_structure")->get();


        return view("admin.partenaire.create-partenaire", compact("all_pays", "partenaire","all_partenaires"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EnregistrerPartenaireRequest $request)
    {
        if (!Auth::user()->isAuthorized("partenaires","create")){

            abort(403);
        }

        $this->validate($request,
        [
            "nom_structure"=>"string|required|unique:partenaires,nom_structure|max:255",
            "sigle"=>"string|required|unique:partenaires,sigle|max:255",
            "tel"=>"string|nullable|unique:partenaires,tel|max:255",
            "email"=>"string|nullable|unique:partenaires,email|max:255",
            "statut"=>"string|required|max:255",
            "partenaire_parent"=>"integer|nullable|exists:partenaires,id",
            "categorie_partenaire"=>"string|required|max:255",
            "pays_id"=>"string|required|exists:pays,id",
            "bp"=>"string|nullable|max:255",
            "breve_presentation"=>"string|nullable|max:255",
            "type_partenaire"=>"string|required|exists:types_partenaires,intitule|max:255",
            'logo' => 'nullable|max:2000|mimes:jpeg,png'
        ]);

        $full_filename="";
        if($request->hasFile("logo_image")){


            $name = Str::slug($request->file('logo_image')->getClientOriginalName());

            // $path = $request->file('document')->store('public/files');


            $fileName = time().'-'.$name.'.'.$request->logo_image->extension();

            $dossier = "storage/files/partenaires/";
            $request->logo_image->move($dossier, $fileName);
            $full_filename = $dossier.$fileName;
        }

        $request->logo = $full_filename;
        $request->slug = Str::slug(($request->nom_structure));

        $request->localisation_partenaire = ($request->statut_partenaire == "publique national" || $request->statut_partenaire == "privé national")?"national":"etrangere";

        
        $partenaire = Partenaire::create($request->all());

        if($partenaire){

            $partenaire->logo = $full_filename;
            $partenaire->save();
        }

        //enregistrement automatique d'une structure du nom de "toutes les structures de ce partenaire"
        // $structure = new StructureAffilieePartenaire();

        // $structure->nom_structure = "Toutes les structures de ".$partenaire->intitule;
        // $structure->partenaire_id = $partenaire->id;
        // $structure->save();

        return redirect()->route("partenaire.create")->with("message","Partenaire bien enregistré...");

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Partenaire  $partenaire
     * @return \Illuminate\Http\Response
     */
    public function show(Partenaire $partenaire)
    {
        if (!Auth::user()->isAuthorized("partenaires","read")){

            abort(403);
        }

        $partenaire = Partenaire::with("pays")->find($partenaire->id);

        $list_structures_affiliees = $partenaire->listStructuresAffiliees()->get();

        $accords_cooperation_impliques = $partenaire->accordsCooperations()->paginate(8);

        return view("admin.partenaire.show-partenaire",compact("partenaire","list_structures_affiliees","accords_cooperation_impliques"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Partenaire  $partenaire
     * @return \Illuminate\Http\Response
     */
    public function edit(Partenaire $partenaire)
    {
        if (!Auth::user()->isAuthorized("partenaires","edit")){

            abort(403);
        }

        $all_pays = Pays::orderBy("nom_pays","desc")->get();

        $all_partenaires = Partenaire::orderBy("nom_structure")->get();

        return view("admin.partenaire.create-partenaire", compact("all_pays","partenaire","all_partenaires"));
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

        if (!Auth::user()->isAuthorized("partenaires","edit")){

            abort(403);
        }

        $full_filename=$partenaire->logo;
        if($request->hasFile("logo_image")){


            $name = Str::slug($request->file('logo_image')->getClientOriginalName());

            // $path = $request->file('document')->store('public/files');


            $fileName = time().'-'.$name.'.'.$request->logo_image->extension();

            $dossier = "storage/files/partenaires/";
            $request->logo_image->move($dossier, $fileName);
            $full_filename = $dossier.$fileName;
        }

        $request->logo = $full_filename;
        $request->slug = Str::slug(($request->nom_structure));        

        $request->localisation_partenaire = ($request->statut_partenaire == "publique national" || $request->statut_partenaire == "privé national")?"national":"etrangere";

        $update = $partenaire->update($request->all());
        
        if($update && $full_filename != $partenaire->logo){

            $partenaire->logo = $full_filename;
            $partenaire->save();
        }
        return redirect()->route("partenaire.create")->with("message","Partenaire bien mis à jour...");

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Partenaire  $partenaire
     * @return \Illuminate\Http\Response
     */
    public function destroy(Partenaire $partenaire)
    {

        //
    }
}
