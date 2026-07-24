<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\AccordCadre;
use App\Models\AccordCooperation;
use App\Models\EtudiantsInternationaux;
use App\Models\StructureAffilieePartenaire;
use App\Models\Pays;
use App\Models\Partenaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminPanelController extends Controller
{

    public function __construct()
    {
        $this->middleware("auth");
    }

    public function index(){



        if (!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $nb_accords_cooperation = 0;
        $quelques_accords_en_cours=[];

        $nb_accords_cadre = 0;
        // $nb_accords_cadre = AccordCooperation::where("nature_accord","Accord Cadre de Coopération")->count();
        // $nb_accords_cadre = AccordCadre::count();

        $nb_etudiants_internationaux = EtudiantsInternationaux::count();

        // APPLICATION DES RESTRICTIONS DE PORTEE DE VUE SI L'UTILISATEUR A UNE PORTEE LIMITEE A SON UNIVERSITE

        if(Auth::user()->portee_vue == "universite" && Auth::user()->universite_id != 0){


            $nb_accords_cadre = AccordCooperation::
            where("partenaire_beninois_id",Auth::user()->universite_id)
            ->where("nature_accord","Accord Cadre de Coopération")
            ->count();

            
            $nb_accords_cooperation = AccordCooperation::
            where("partenaire_beninois_id",Auth::user()->universite_id)->count();


            $quelques_accords_en_cours = AccordCooperation::with([
                "etablissement_cible_accord_cooperation",
                "nature_accord",
                "partenaires",
                "partenaire_beninois",
                "etapesAccords"
            ])
            
            ->whereIn("partenaire_beninois_id", explode(",",Auth::user()->universite_id))
            // ->OrWhereIn("partenaire_id", explode(",",Auth::user()->universite_id))
            ->simplePaginate(5);

        }
        else
        {
            $nb_accords_cooperation = AccordCooperation::count();
            $nb_accords_cadre = AccordCooperation::where("nature_accord","Accord Cadre de Coopération")->count();

            $quelques_accords_en_cours = AccordCooperation::with([
                "etablissement_cible_accord_cooperation",
                "nature_accord",
                "partenaires",
                "partenaire_beninois",
                "etapesAccords"
            ])
            ->simplePaginate(5);
        }

        $all_partenaires_beninois_avec_accords = Partenaire::with("accordsCooperations")
        ->where("localisation_partenaire","national")
        ->whereIn("id",function($query){

            $query->select("partenaire_id")
            ->from("accord_cooperation_partenaire_relationships");
        })
        ->get();


        $list_natures_accord_groupby = DB::table("accord_cooperations")
        ->select("nature_accord",DB::raw("count(*) as total_accord"))
        ->groupBy("nature_accord")
        ->get();

      
        

        return view("admin.accueil", compact("nb_accords_cooperation","nb_accords_cadre","nb_etudiants_internationaux","quelques_accords_en_cours","all_partenaires_beninois_avec_accords","list_natures_accord_groupby"));
    }

    public function store(Request $request){


        dd($request->all());
    }
}
