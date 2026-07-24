<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\ArrimageOdd;
use App\Models\ArrimagePnd;
use App\Models\Arrondissement;
use App\Models\Axe;
use App\Models\Commune;
use App\Models\Departement;
use App\Models\EtapeAccord;
use App\Models\NatureAccord;
use App\Models\ObjectifPlanStrategiqueStructure;
use App\Models\OrganeTutelle;
use App\Models\Pays;
use App\Models\Pilier;
use App\Models\SecteurActiviteProjet;
use App\Models\TypeBesoin;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParametrageController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware("auth");
    }

    function getListPays(){


        if(!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $all_pays = Pays::orderBy("nom_pays","asc")->get();


        return view("admin.params.index-pays", compact("all_pays"));
    }


    function getListDepartement(){


        if(!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $all_departements = Departement::orderBy("nom_departement","asc")->get();


        return view("admin.params.index-departement", compact("all_departements"));
    }


    function getListCommunes(){


        if(!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $all_communes = Commune::with("departement")
        ->orderBy("nom_commune","asc")
        // ->groupBy("nom_departement")
        ->get();


        return view("admin.params.index-communes", compact("all_communes"));
    }



    function getListArrondissemnts(){


        if(!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $all_arrondissements = Arrondissement::with([
            "commune",
            "commune.departement"
        ])
        ->orderBy("nom_arrondissement","asc")
        // ->groupBy("nom_departement")
        ->get();


        return view("admin.params.index-arrondissements", compact("all_arrondissements"));
    }



    function getListVillages(){


        if(!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $all_villages = Village::with([
            "arrondissement",
            "arrondissement.commune",
            "arrondissement.commune.departement"
        ])
        ->orderBy("nom_village","asc")
        // ->groupBy("nom_departement")
        ->get();


        return view("admin.params.index-villages", compact("all_villages"));
    }


    function getListEtapeAccord(){

        if(!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $all_etapes_accords = EtapeAccord::orderBy("created_at","desc")->get();

        return view("admin.params.index-etapes-accord", compact("all_etapes_accords"));
    }




    function getListNatureAccord(){

        if(!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $all_natures_accord = NatureAccord::all();

        return view("admin.params.index-nature-accord", compact("all_natures_accord"));
    }


    function getListObjectifPlanStrategique(){

        if(!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $all_objectif_plan_strategique = ObjectifPlanStrategiqueStructure::all();

        return view("admin.params.index-objectif-plan-strategique", compact("all_objectif_plan_strategique"));
    }


    function getListOrganesTutelle(){

        if(!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $organes_tutelle = OrganeTutelle::all();

        return view("admin.params.index-organe-tutelle", compact("organes_tutelle"));
    }


    function getListPiliers(){

        if(!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $all_piliers = Pilier::all();

        return view("admin.params.index-pilier", compact("all_piliers"));
    }



    function getListAxes(){

        if(!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $all_axes = Axe::all();

        return view("admin.params.index-axes", compact("all_axes"));
    }


    function getListODD(){

        if(!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $all_odd = ArrimageOdd::all();

        return view("admin.params.index-odd", compact("all_odd"));
    }


    function getListPND(){

        if(!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $all_pnd = ArrimagePnd::all();

        return view("admin.params.index-pnd", compact("all_pnd"));
    }


    function getListSecteurActivite(){

        if(!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $all_secteur_activites = SecteurActiviteProjet::all();

        return view("admin.params.index-secteur-activite", compact("all_secteur_activites"));
    }



    function getListTypeBesoins(){

        if(!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $list_types_besoins = TypeBesoin::all();

        return view("admin.params.index-gerer-type-besoin", compact("list_types_besoins"));
    }
}
