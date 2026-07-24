<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\EnregistrerBesoinRequest;
use App\Models\Besoin;
use App\Models\InfosBesoin;
use App\Models\Partenaire;
use App\Models\PartenaireBesoin;
use App\Models\TypeBesoin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BesoinController extends Controller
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
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!Auth::user()->isAuthorized("besoin_universite","create")){

            abort(403);
        }

        $besoin = new Besoin();
        $all_partenaire_binois = Partenaire::
            join('pays','partenaires.pays_id','=','pays.id')
            ->where('nom_pays','Benin')
            ->select('partenaires.*')->get();
            // dd($all_partenaire_binois);
            $all_struct_aff_part_beninois = DB::table('structure_affiliee_partenaires')
            ->join('partenaires','partenaires.id','=','structure_affiliee_partenaires.partenaire_id')
            ->join('pays','pays.id','=','partenaires.pays_id')
            ->where('nom_pays','Benin')->get();
            // dd($struct_aff_part_beninois);
        $all_types_besoins = TypeBesoin::all();



        return view("admin.besoins.create-besoins", compact("besoin", "all_partenaire_binois","all_struct_aff_part_beninois","all_types_besoins"));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EnregistrerBesoinRequest $request)
    {

        if (!Auth::user()->isAuthorized("besoin_universite","create")){

            abort(403);
        }

        $struct_aff = $request->struct_aff_ben;

        $code_erreur=0;

        if(empty($struct_aff)){
            $type_demandeur = 'structure_affiliee_structure';
        }else{
            $type_demandeur = 'partenaire';
        }
        $info_besoin = new InfosBesoin;
        $info_besoin->demandeur_besoin = $request->demandeur_besoin;
        $info_besoin->type_demandeur = $type_demandeur;
        $info_besoin->description_besoin = $request->description_besoin;
        $info_besoin->save();
        // dd($info_besoin->id);
        $info_besoin_id = $info_besoin->id;
// enregistrement des partenaires potentiels

        if(!session()->has("list_partenaires_potentiels_objet")){
            $message = 'vous devez choisir les partenaires potentiels';
            $code_erreur=1;

        }elseif(!session()->has("besoin_description")){
            $message = 'vous devez choisir les types de besoins';
            $code_erreur=1;

        }else{
            foreach(session()->get("list_partenaires_potentiels_objet") as $partenaire){
                $partenaire_besoins = new PartenaireBesoin;
                $partenaire_besoins->infos_besoin_id = $info_besoin_id;
                $partenaire_besoins->partenaire_id = $partenaire->id;
                $partenaire_besoins->type_partenaire = $type_demandeur;
                $partenaire_besoins->save();
            }
            foreach(session()->get("besoin_description") as $types_bes){
                $besoin = new Besoin;
                $besoin->libelle_besoin = $types_bes["besoin"]??"Non spécifié";
                $besoin->infos_besoin_id =  $info_besoin_id;
                $besoin->description =  $types_bes["description"];
                $besoin->save();

            }

            session()->forget("besoin_description");
            session()->forget("list_partenaires_potentiels_objet");
            session()->forget("list_partenaires_potentiels");
        }


    //    enregistrement des besoins

        // if(session()->has("besoin_description")){
        //     foreach(session()->get("besoin_description") as $types_bes){
        //         $besoin = new Besoin;
        //         $besoin->libelle_besoin = $types_bes["besoin"];
        //         $besoin->infos_besoin_id =  $info_besoin_id;
        //         $besoin->description =  $types_bes["description"];
        //         $besoin->save();

        //     }

        //     session()->forget("besoin_description");
        //     session()->forget("list_partenaires_potentiels_objet");
        //     session()->forget("list_partenaires_potentiels");

        // }else{
        //     $message = 'vous devez choisir les partenaires potentiels';
        //     $code_erreur=1;
        // }



        if($code_erreur ==0){

            return redirect()->route("besoin.create")->with(
                [
                    "message"=>$message??"besoin bien enregistré...",
                    "code_erreur"=>$code_erreur??0
                    ]);
        }
        else{

            return redirect()->route("besoin.create")->with(
                [
                    "message"=>$message??"besoin bien enregistré...",
                    "code_erreur"=>$code_erreur??0
                    ])
                    ->withInput();
        }


    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
