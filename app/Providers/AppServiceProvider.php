<?php

namespace App\Providers;

use App\Enums\CategorieInstitution;
use App\Models\Accord;
use App\Models\EtapeAccord;
use App\Models\Partenaire;
use App\Models\Pays;
use App\Models\Projet;
use App\Models\Role;
use App\Models\TypeBesoin;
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
        $all_accords = Accord::all();
        $all_types_besoins = TypeBesoin::all();
        $list_partenaires = Partenaire::all();
        $list_etablissements = Partenaire::whereNotNull("partenaire_parent_id");

        $nb_structures_partenaires = Partenaire::whereNotNull("partenaire_parent_id")->count();
        $nb_projet = Projet::count();
        $nb_accords = Accord::count();
        $nb_pays = Pays::count();
        $all_etapes_accords = EtapeAccord::orderBy("id","asc")->get();

        $list_pays_all = Pays::all();

        $all_types_partenaires = CategorieInstitution::cases();
        $all_accords_pagin = Accord::paginate(10);

        $all_roles = Role::all();

        $all_partenaires_beninois = Partenaire::
        join("pays","partenaires.pays_id","=","pays.id")
        ->where('nom_pays',"Bénin")
        ->select('intitule',"partenaires.id as id","sigle","bp","tel","breve_presentation","categorie_institution","categorie_partenariat","email","pays_id","partenaire_parent_id","agree","logo","partenaires.longitude","partenaires.latitude")
        ->orderBy("intitule","asc")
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
