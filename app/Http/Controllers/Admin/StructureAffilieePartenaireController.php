<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\EnregistrerStructureAffilieeRequest;
use App\Models\Partenaire;
use App\Models\StructureAffilieePartenaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StructureAffilieePartenaireController extends Controller
{

    function __construct()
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



        $all_structures_affiliees = StructureAffilieePartenaire::with("partenaireAffilie")->get();


        return view("admin.structure-partenaire.index-structure-partenaire",compact("all_structures_affiliees"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!Auth::user()->isAuthorized("structure_affiliee_partenaire","create")){

            abort(403);
        }


        $structureAffilieePartenaire = new StructureAffilieePartenaire();

        $list_partenaires = Partenaire::all();


        return view("admin.structure-partenaire.create-structure-partenaire",compact("structureAffilieePartenaire","list_partenaires"));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EnregistrerStructureAffilieeRequest $request)
    {
        if (!Auth::user()->isAuthorized("structure_affiliee_partenaire","create")){

            abort(403);
        }

        $structure_save = StructureAffilieePartenaire::create($request->all());

        $list_partenaires = Partenaire::all();
        return redirect()->route("structure-partenaire.create")->with("message","Structure bien enregistrée");


    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\StructureAffilieePartenaire  $structureAffilieePartenaire
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (!Auth::user()->isAuthorized("structure_affiliee_partenaire","read")){

            abort(403);
        }

        $structureAffilieePartenaire = StructureAffilieePartenaire::with(["partenaireAffilie"])->find($id);

        $list_accords_beneficies = $structureAffilieePartenaire->accordsBeneficies()->paginate(8);

        
        
        return view("admin.structure-partenaire.show-structure-partenaire",compact("list_accords_beneficies","structureAffilieePartenaire"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\StructureAffilieePartenaire  $structureAffilieePartenaire
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!Auth::user()->isAuthorized("structure_affiliee_partenaire","edit")){

            abort(403);
        }

        $structureAffilieePartenaire = StructureAffilieePartenaire::find($id);
        
        $list_partenaires = Partenaire::all();

        return view("admin.structure-partenaire.create-structure-partenaire",compact("structureAffilieePartenaire","list_partenaires"));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\StructureAffilieePartenaire  $structureAffilieePartenaire
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (!Auth::user()->isAuthorized("structure_affiliee_partenaire","edit")){

            abort(403);
        }

        $structureAffilieePartenaire = StructureAffilieePartenaire::find($id);
        $structure = $structureAffilieePartenaire->update($request->all());
        return redirect()->route("structure-partenaire.create")->with("message","Structure bien mise à jour...");

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\StructureAffilieePartenaire  $structureAffilieePartenaire
     * @return \Illuminate\Http\Response
     */
    public function destroy(StructureAffilieePartenaire $structureAffilieePartenaire)
    {
        //
    }
}
