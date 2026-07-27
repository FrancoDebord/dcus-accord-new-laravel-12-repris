<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AccordType;
use App\Enums\CategorieInstitution;
use App\Enums\TypeIndividuMobilite;
use App\Http\Controllers\Controller;
use App\Models\Accord;
use App\Models\IndividuMobilite;
use App\Models\NatureAccord;
use App\Models\Partenaire;
use App\Models\Pays;
use App\Models\Projet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminPanelController extends Controller
{
    /**
     * `quelques_accords_en_cours` (legacy) est retiré : la section qui l'affichait dans
     * admin/accueil.blade.php est entièrement commentée depuis avant cette réécriture, ce
     * n'était plus qu'une requête payée pour rien à chaque chargement du dashboard.
     */
    public function index()
    {
        if (! Auth::user()->hasPermission('admin', 'read')) {
            abort(403);
        }

        $nb_partenaire = Partenaire::count();
        $nb_projet = Projet::count();
        $nb_accords = Accord::count();
        $nb_pays = Pays::count();

        $nb_accords_cooperation = Accord::where('type', AccordType::Cooperation)->count();
        $nb_accords_cadre = Accord::where('type', AccordType::Cadre)->count();

        $nb_etudiants_internationaux = IndividuMobilite::where('type_individu', TypeIndividuMobilite::Etudiant)->count();

        $all_partenaires_beninois_avec_accords = Partenaire::with('accords')
            ->whereIn('categorie_institution', [CategorieInstitution::UniversitePubliqueBeninoise, CategorieInstitution::Epes])
            ->whereHas('accords')
            ->get();

        $list_natures_accord_groupby = NatureAccord::withCount(['accords' => function ($query) {
            $query->where('type', AccordType::Cooperation);
        }])->get()->map(fn ($nature) => (object) [
            'nature_accord' => $nature->intitule_nature,
            'total_accord' => $nature->accords_count,
        ]);

        return view('admin.accueil', compact(
            'nb_partenaire',
            'nb_projet',
            'nb_accords',
            'nb_pays',
            'nb_accords_cooperation',
            'nb_accords_cadre',
            'nb_etudiants_internationaux',
            'all_partenaires_beninois_avec_accords',
            'list_natures_accord_groupby'
        ));
    }

    public function store(Request $request)
    {
        dd($request->all());
    }
}
