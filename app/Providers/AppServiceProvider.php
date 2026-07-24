<?php

namespace App\Providers;

use App\Models\AccordCooperation;
use App\Models\EtapeAccord;
use App\Models\Partenaire;
use App\Models\Pays;
use App\Models\Projet;
use App\Models\Role;
use App\Models\StructureAffilieePartenaire;
use App\Models\TypeBesoin;
use App\Models\TypePartenaire;
use App\Models\Universite;
use Illuminate\Support\Facades\Auth;
//use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

        if (Auth::check()) {
        }
        
        $nb_partenaire = Partenaire::count();
        $all_accords = AccordCooperation::all();
        $all_types_besoins = TypeBesoin::all();
        $list_partenaires = Partenaire::all();
        $list_etablissements = Partenaire::whereNotNull("partenaire_parent");

        $nb_structures_partenaires = Partenaire::whereNotNull("partenaire_parent")->count();
        $nb_projet = Projet::count();
        $nb_accords = AccordCooperation::count();
        $nb_pays = Pays::count();
        $all_etapes_accords = EtapeAccord::orderBy("level","asc")->get();
        
        $list_pays_all = Pays::all();

        $all_types_partenaires = TypePartenaire::all();
        $all_accords_pagin = AccordCooperation::paginate(10);

        $all_roles = Role::all();
        
        $all_partenaires_beninois=Partenaire::
        join("pays","partenaires.pays_id","=","pays.id")
        ->where('nom_pays',"Bénin")
        ->select('nom_structure',"partenaires.id as id","sigle","bp","tel","breve_presentation","type_partenaire","categorie_partenaire","statut","email","pays_id","partenaire_parent","agree","logo","longitude_partenaire","latitude_partenaire")
        ->orderBy("nom_structure","asc")
        ->get();

        
        // $all_partenaires_beninois=Partenaire::
        // join("pays","partenaires.pays_id","=","pays.id")
        // ->where('nom_pays',"Bénin")->select('intitule',"partenaires.id")
        // ->orderBy("intitule","asc")
        // ->get();
        

        $all_information_additionnelle_type =[
            "oui_non"=>"Réponse Oui/Non",
            "date"=>"Une date",
            "text"=>"Une réponse quelconque (du texte)",
            "néant"=>"Aucune information n'est requise"
        ];

        session()->put([3=>1,5=>10]);
        


        view()->share('all_information_additionnelle_type', $all_information_additionnelle_type);
        // view()->share('app_url_online', $app_url_online);
        view()->share('all_types_besoins', $all_types_besoins);
        view()->share('all_accords', $all_accords);
        view()->share('all_etapes_accords', $all_etapes_accords);
        view()->share('all_types_partenaires', $all_types_partenaires);
        view()->share('nb_partenaire', $nb_partenaire);
        view()->share('list_partenaires', $list_partenaires);
        view()->share('list_etablissements', $list_etablissements);
        view()->share('nb_structures_partenaires', $nb_structures_partenaires);
        view()->share('nb_accords', $nb_accords);
        view()->share('nb_pays', $nb_pays);
        view()->share('all_accords_pagin', $all_accords_pagin);
        view()->share('all_roles', $all_roles);

        view()->share('all_partenaires_beninois', $all_partenaires_beninois);
        view()->share('list_pays_all', $list_pays_all);
        view()->share('nb_projet', $nb_projet);


        /**
         * Liste des profils administrateurs disponibles dans la base
         */

         view()->share('all_profils_utilisateurs', Role::where("is_enabled",1)->get());
        
    }
}
