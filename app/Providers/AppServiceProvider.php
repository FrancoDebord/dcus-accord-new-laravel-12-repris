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
use App\Models\PersonalAccessToken;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
//use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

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
        // Étape 11 : PersonalAccessToken n'a pas de connexion explicite par défaut -- retombe sur
        // la connexion legacy pour ses lookups statiques (validation d'un jeton Bearer) alors que
        // les jetons sont créés sur `new` (héritée de User::$connection). Écriture et lecture sur
        // deux bases différentes, jeton jamais retrouvé sans ceci.
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);

        // Étape 11 : le groupe de middleware `api` applique throttle:api par défaut, mais ce
        // limiteur n'était défini nulle part (routing/bootstrap reconstruits à la main pour ce
        // projet plutôt que via le scaffolding standard L11+) -- toute requête API authentifiée
        // faisait une erreur 500 (MissingRateLimiterException) au lieu d'être simplement throttlée.
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        if (Auth::check()) {
        }
        
        $nb_partenaire = Partenaire::count();
        $all_accords = Accord::all();
        $all_types_besoins = TypeBesoin::all();
        $list_partenaires = Partenaire::all();
        // Étape 11 : ->get() manquant -- $list_etablissements était un Builder non exécuté, pas
        // une Collection. `dialog-select-etablissements-cibles.blade.php` (incluse sur TOUTE page
        // admin, y compris la page d'erreur 403 elle-même) plantait dès qu'un visiteur non
        // autorisé déclenchait un vrai 403 en conditions HTTP réelles (jamais vu en tinker, où
        // seul le HttpException était intercepté sans jamais faire rendre la vue d'erreur).
        $list_etablissements = Partenaire::whereNotNull("partenaire_parent_id")->get();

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
