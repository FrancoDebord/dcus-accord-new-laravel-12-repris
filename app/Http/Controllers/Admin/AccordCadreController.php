<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\EnregistrerAccordCadreRequest;
use App\Models\AccordCadre;
use App\Models\AccordCooperation;
use App\Models\Partenaire;
use App\Models\Pays;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AccordCadreController extends Controller
{

    
    function __construct(){

        $this->middleware("auth");
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        //

        if (!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $list_accord_cadres = AccordCadre::orderBy("date_signature","desc")->get();

        foreach ($list_accord_cadres as $key => $accord_cadre) {

            if($accord_cadre->type_partie == "pays"){

                $pays = Pays::find($accord_cadre->identifiant_partie);

                $list_accord_cadres [$key]->partie = $pays;
                
            }
            else
            {
                $partenaire = Partenaire::find($accord_cadre->identifiant_partie);

                $list_accord_cadres [$key]->partie = $partenaire;
            }
        }

        return view("admin.accord-cadre.index-accord-cadre", compact("list_accord_cadres"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!Auth::user()->isAuthorized("accord_cadre","create")){

            abort(403);
        }


        $accord_cadre = new AccordCadre();

        $list_pays = Pays::orderBy("nom_pays","asc")->get();
        $institutions_multilaterales = Partenaire::where("categorie_partenaire","multi-latéral")
        ->get();
        
        
        return view("admin.accord-cadre.create-accord-cadre", compact("accord_cadre","list_pays","institutions_multilaterales"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EnregistrerAccordCadreRequest $request)
    {
        if (!Auth::user()->isAuthorized("accord_cadre","create")){

            abort(403);
        }

        $fileName="";
        $full_filename = "";

        if($request->hasFile("document")){


            // $name = $request->file('document')->getClientOriginalName();
    
            $fileName = time().'-'.Str::slug($request->intitule).".".$request->document->extension();  
            // $fileName = time().'-'.$name.'.'.$request->document->extension();  

            $dossier = 'storage/files/accord_cadre/';
            $full_filename = $dossier.$fileName;

            $request->document->move($dossier, $full_filename);

        }

        $accordCadre = new AccordCadre();

        $accordCadre->intitule_accord_cadre = $request->intitule;
        $accordCadre->resume_accord_cadre = $request->resume_accord_cadre;
        $accordCadre->objectif_accord_cadre = $request->objectif_accord_cadre;
        $accordCadre->identifiant_partie = $request->identifiant_partie;
        $accordCadre->document = $full_filename;
        $accordCadre->url_download_accord = $full_filename;
        $accordCadre->type_partie = $request->type_partie;
        $accordCadre->date_signature = $request->date_signature;
        $accordCadre->duree_accord_cadre_annee = $request->duree_accord_cadre_annee;
        $accordCadre->domaine_accord_cadre = implode(",",$request->domaine_accord_cadre);

        $accord_save =  $accordCadre->save();


        return redirect()->route("accord-cadre.create")->with([
            "message"=>  $message??"Accord cadre bien enregistré",
            "code_erreur"=>$code_erreur??0
            ]);

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AccordCadre  $accordCadre
     * @return \Illuminate\Http\Response
     */
    public function show(AccordCadre $accordCadre)
    {

        if (!Auth::user()->isAuthorized("accord_cadre","read")){

            abort(403);
        }

        if($accordCadre->type_partie == "pays"){

            $pays = Pays::find($accordCadre->identifiant_partie);

            $accordCadre->partie = $pays;
            
        }
        else
        {
            $partenaire = Partenaire::find($accordCadre->identifiant_partie);

            $accordCadre->partie = $partenaire;
        }

        $nb_accords_cooperation_concernes = AccordCooperation::
        where("reference_accord_cadre",$accordCadre->id)
        ->count();

        $accordCadre->nb_accord_cooperations = $nb_accords_cooperation_concernes;

        $list_accords_cooperation = AccordCooperation::
        where("reference_accord_cadre",$accordCadre->id)
        ->get();

        $accordCadre->list_accords_cooperation= $list_accords_cooperation;


  

        return view("admin.accord-cadre.show-accord-cadre", compact("accordCadre"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AccordCadre  $accordCadre
     * @return \Illuminate\Http\Response
     */
    public function edit(AccordCadre $accord_cadre)
    {
        if (!Auth::user()->isAuthorized("accord_cadre","edit")){

            abort(403);
        }

        $list_pays = Pays::orderBy("nom_pays","asc")->get();
        $institutions_multilaterales = Partenaire::where("categorie_partenaire","multi-latéral")
        ->get();
        
        
        return view("admin.accord-cadre.create-accord-cadre", compact("accord_cadre","list_pays","institutions_multilaterales"));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AccordCadre  $accordCadre
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AccordCadre $accordCadre)
    {

        if (!Auth::user()->isAuthorized("accord_cadre","edit")){

            abort(403);
        }

        $fileName=$accordCadre->document;

        $full_filename = $accordCadre->url_download_accord;

        if($request->hasFile("document")){


            // $name = $request->file('document')->getClientOriginalName();
    
            // $fileName = time().'-'.$name.'.'.$request->document->extension();  
            $dossier = 'storage/files/accord_cadre/';
            $fileName = time().'-'.Str::slug($request->intitule).".".$request->document->extension();  
            $full_filename = $dossier.$fileName;

            $request->document->move($dossier , $full_filename);
        }

        $accordCadre->intitule_accord_cadre = $request->intitule;
        $accordCadre->resume_accord_cadre = $request->resume_accord_cadre;
        $accordCadre->objectif_accord_cadre = $request->objectif_accord_cadre;
        $accordCadre->identifiant_partie = $request->identifiant_partie;
        $accordCadre->document = $full_filename;
        $accordCadre->url_download_accord = $full_filename;
        $accordCadre->type_partie = $request->type_partie;
        $accordCadre->date_signature = $request->date_signature;
        $accordCadre->duree_accord_cadre_annee = $request->duree_accord_cadre_annee;
        $accordCadre->domaine_accord_cadre = implode(",",$request->domaine_accord_cadre);

        $accord_save =  $accordCadre->save();


        return redirect()->route("accord-cadre.create")->with([
            "message"=>  $message??"Accord cadre bien mis à jour",
            "code_erreur"=>$code_erreur??0
            ]);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AccordCadre  $accordCadre
     * @return \Illuminate\Http\Response
     */
    public function destroy(AccordCadre $accordCadre)
    {
        //
    }
}
