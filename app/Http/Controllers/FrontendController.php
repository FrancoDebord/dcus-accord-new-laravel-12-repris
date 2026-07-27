<?php

namespace App\Http\Controllers;

use App\Enums\AccordPartenaireRole;
use App\Enums\AccordType;
use App\Models\Accord;
use App\Models\AccordPartenaire;
use App\Models\Actualite;
use App\Models\Contact;
use App\Models\Newsletter;
use App\Models\Partenaire;
use App\Models\Pays;
use App\Models\Projet;
use App\Models\ServiceDcus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FrontendController extends Controller
{
    public function index(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'email' => ['min:10', 'max:250', 'email:rfc,dns', Rule::unique(Newsletter::class, 'email')],
            ]);
            $email = $request->input('email');
            if ($email && Newsletter::create(['email' => $email])) {
                $request->session()->flash('message', 'Email envoyé avec succès. Merci !');
            }
        }

        $all_accords_pagin = Accord::where('type', AccordType::Cooperation)->orderBy('date_signature', 'desc')->simplePaginate(10);

        $top_accords = Accord::where('type', AccordType::Cooperation)->orderBy('date_signature', 'desc')->take(5)->get()
            ->merge(Accord::where('type', AccordType::Cadre)->orderBy('date_signature', 'desc')->take(5)->get())
            ->sortByDesc('date_signature')
            ->values();

        $all_actualites = Actualite::orderBy('date_actu', 'desc')->take(20)->get();
        $all_actualites_affichees = Actualite::orderBy('date_actu', 'desc')->take(8)->get();

        $tab_images = [];
        foreach ($all_actualites as $news) {
            $list_images = explode(',', $news->images);
            $tab_images[] = [
                'titre_actualite' => $news->titre_actualite,
                'image' => $list_images[0] != '' ? $list_images[0] : 'default_news.jpg',
                'contenu' => $news->resume_actu,
                'view_route' => route('viewNews', ['id' => $news->id, 'slug' => $news->slug]),
            ];
        }

        $nb_partenaires = Partenaire::count();
        $nb_sous_structures = Partenaire::whereNotNull('partenaire_parent_id')->count();
        $nb_accord_cooperation = Accord::where('type', AccordType::Cooperation)->count();
        $nb_projets = Projet::count();
        $nb_acccord_cadre = Accord::where('type', AccordType::Cadre)->count();

        $partenaires_a_la_une = Partenaire::whereNotNull('logo')
            ->where('a_la_une', true)->orderBy('sigle', 'desc')->limit(12)->get();

        $page = 'home';

        return view('accueil_frontend', compact(
            'all_accords_pagin',
            'all_actualites',
            'tab_images',
            'all_actualites_affichees',
            'nb_partenaires',
            'nb_sous_structures',
            'nb_accord_cooperation',
            'nb_projets',
            'nb_acccord_cadre',
            'top_accords',
            'page',
            'partenaires_a_la_une'
        ));
    }

    function statistique_an(Request $request)
    {
        $labels_an = [];
        $data_an = [];

        $driver = config('database.connections.new.driver');
        $query = DB::connection('new')->table('accords')->where('type', AccordType::Cooperation->value);

        if ($driver == 'pgsql') {
            $list_accords_an = (clone $query)
                ->select(DB::raw('count(*) as count'), DB::raw("date_part('year', date_signature) as annee"))
                ->groupBy('annee')
                ->get();
        } else {
            $list_accords_an = (clone $query)
                ->select(DB::raw('count(*) as count'), DB::raw('year(date_signature) as annee'))
                ->groupBy('annee')
                ->get();
        }

        foreach ($list_accords_an as $accord) {
            $labels_an[] = $accord->annee;
            $data_an[] = $accord->count;
        }

        return response()->json(compact('labels_an', 'data_an'));
    }

    /**
     * La recherche legacy dupliquait ~140 lignes de if/else imbriqués (cooperation vs cadre) et
     * construisait le LIKE via DB::raw("'%".$q."%'") -- une injection SQL exploitable depuis ce
     * formulaire public (aucun paramètre bindé, concaténation directe de l'entrée utilisateur).
     * Remplacé par un unique query builder paramétré, filtré par le discriminant `type`.
     */
    function rechercher_accord(Request $request)
    {
        $all_recherche_resultats = [];
        $all_recherche_cadres = [];
        $type = [];

        if ($request->action) {
            $accordType = $request->type_document == 'accord_cooperation' ? AccordType::Cooperation : AccordType::Cadre;
            $type = $accordType === AccordType::Cooperation ? 'cooperation' : 'cadre';
            $nb = 12;

            $query = Accord::where('type', $accordType);

            if ($request->date_debut && $request->date_fin) {
                $query->whereBetween('date_signature', [$request->date_debut, $request->date_fin]);
            } elseif ($request->date_debut) {
                $query->where('date_signature', '>=', $request->date_debut);
            } elseif ($request->date_fin) {
                $query->where('date_signature', '<=', $request->date_fin);
            }

            if ($request->q) {
                $query->where('intitule', 'like', '%' . $request->q . '%');
            }

            if ($accordType === AccordType::Cooperation) {
                $all_recherche_resultats = $query->with('natures')->simplePaginate($nb);
            } else {
                $all_recherche_cadres = $query->simplePaginate($nb);
            }
        }

        $page = 'accords';

        return view('rechercher_accord', compact('all_recherche_resultats', 'all_recherche_cadres', 'type'));
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'nom' => 'required|min:2|max:250',
            'objet' => 'required|min:2|max:250',
            'email' => 'min:10|max:250|email:rfc,dns',
            'message' => 'required|min:5|max:20000',
        ]);

        $requestData = $request->all();
        $nom = $request->input('nom');
        $email = $request->input('email');
        $objet = $request->input('objet');
        $message = $request->input('message');
        $signature = "\nPLATEFORME DE GESTION DES ACCORDS DE COOPÉRATION UNIVERSITAIRE ET SCIENTIFIQUE -  BENIN
        \n";
        $url = 'https://cooperation-universitaire.bj';
        $titre1 = "NOUVEAU MESSAGE DU FORMULAIRE CONTACT\n\n";
        $titre2 = "VOTRE MESSAGE ENVOYÉ  SUR LE FORMULAIRE CONTACT DE LA PLATEFORME - DCUS:\n\n";
        $contenuCourriel = "Nom et prénom(s): $nom\n";
        $contenuCourriel .= "Email: $email\n";
        $contenuCourriel .= "Objet: $objet\n\n";
        $contenuCourriel .= "Message:\n$message\n\n";
        $contenuCourriel .= "______________________________________________________________________________________________\n$signature";
        $contenuCourriel .= "$url\n";
        $msg_admin = $titre1 . '' . $contenuCourriel;
        $msg_user = $titre2 . '' . $contenuCourriel;

        Mail::raw($msg_admin, function ($message) {
            $message->to('secretariat.dcus@gouv.bj')->subject('Nouveau message du formulaire contact');
        });

        Mail::raw($msg_user, function ($message) use ($email) {
            $message->to($email)->subject('Confirmation de réception du formulaire');
        });

        $send = Contact::create($requestData);
        if ($send) {
            $request->session()->flash('info', 'Message envoyé avec succès !');

            return redirect()->to(url('contact?send=yes'));
        }

        return redirect()->back();
    }

    public function DownloadAccordCooperation($id, $slug)
    {
        return $this->downloadAccord($id, 'accord_coop_downl_', 'Accord-coopération-');
    }

    public function DownloadAccordCadre($id, $slug)
    {
        return $this->downloadAccord($id, 'accord_cadre_downl_', 'Accord-cadre-');
    }

    private function downloadAccord($id, string $cookiePrefix, string $filePrefix)
    {
        $accord = Accord::findOrFail($id);

        $temps = 1 * 60 * 60 * 24 * 365;
        $var = $cookiePrefix . $id;
        $tab_accord_down = $_COOKIE[$var] ?? null;

        $existe = ! empty($accord->document_url) && is_file(public_path($accord->document_url));

        if (! $existe) {
            abort(404);
        }

        if ($id != $tab_accord_down) {
            setcookie($var, $id, time() + $temps);
            $accord->increment('nb_telechargements');
        }

        $nom_fichier = $filePrefix . substr(Str::slug($accord->intitule), 0, 50) . '-DOCUS-' . date('d-m-Y-H\Hi') . '.pdf';

        return Response::download(public_path($accord->document_url), $nom_fichier, ['Content-Type' => 'application/pdf']);
    }

    public function viewAccordCooperation(Request $request, $id)
    {
        return $this->renderAccordDetail($id, 'accord_coop');
    }

    public function viewAccordCadre(Request $request, $id)
    {
        return $this->renderAccordDetail($id, 'accord_cadre');
    }

    /**
     * accord_etapes n'a plus de partenaire_id (Phase 3 : une étape de suivi concerne l'accord entier,
     * pas un partenaire précis) -- le détail "étape par partenaire" de l'ancienne page disparaît donc
     * logiquement, remplacé par une liste d'étapes au niveau de l'accord (cf. vue).
     * accord_partenaires.partenaire_id est nullable ("Tous les établissements") : la relation
     * belongsToMany Accord::partenaires() fait un INNER JOIN et n'expose donc jamais ces lignes-là --
     * on interroge le pivot directement pour ne pas les perdre.
     */
    private function renderAccordDetail($id, string $cookiePrefix)
    {
        $accord_cooperation = Accord::with([
            'partenairePrincipal',
            'partenaires',
            'natures',
            'etapes',
            'activitesHorsProjet',
            'projets',
            'accordParent',
        ])->findOrFail($id);

        $temps = 1 * 60 * 60 * 24 * 365;
        $var = $cookiePrefix . $id;
        $tab_accord_cookie = $_COOKIE[$var] ?? null;

        if ($id != $tab_accord_cookie) {
            $accord_cooperation->increment('nb_vues');
            setcookie($var, $id, time() + $temps);
        }

        $table_list_partenaires = [];
        $list_structures_beneificaires = [];

        $pivotRows = AccordPartenaire::where('accord_id', $accord_cooperation->id)->with('partenaire')->get();

        foreach ($pivotRows as $row) {
            $nom = $row->partenaire ? $row->partenaire->intitule : ($row->appellation ?: 'Non défini');
            $label = $nom . ' (' . $row->role->label() . ')';

            if ($row->role === AccordPartenaireRole::EtablissementCible) {
                $list_structures_beneificaires[] = $label;
            } else {
                $table_list_partenaires[] = $label;
            }
        }

        $autres_accords = Accord::where('type', $accord_cooperation->type)
            ->where('id', '<>', $accord_cooperation->id)
            ->orderBy('date_signature', 'desc')
            ->paginate(12);

        $page = 'accords';

        return view('presentation_accord_cooperation', compact(
            'page',
            'accord_cooperation',
            'table_list_partenaires',
            'list_structures_beneificaires',
            'autres_accords'
        ));
    }

    /**
     * Stub legacy jamais implémenté (dd('/')) mais bien lié depuis les cartes d'accord -- redirige
     * simplement vers la liste filtrée par type plutôt que de dupliquer la logique d'accords().
     */
    function typeAccordCooperation($id, $slug)
    {
        $accord = Accord::findOrFail($id);
        $section = $accord->type === AccordType::Cooperation ? 'cooperation' : 'partenariat';

        return redirect()->route('accords', ['section' => $section]);
    }

    function viewNews($id, $slug)
    {
        $news = Actualite::with('publisher')->find($id);

        $list_images = [];

        $autres_actualites = Actualite::orderBy('date_actu', 'desc')->simplePaginate(5);
        $five_last_actualites = Actualite::orderBy('date_actu', 'desc')->take(5)->get();

        if ($news != null) {
            $list_images = explode(',', $news->images);

            if (count($list_images) == 1 && $list_images[0] == '') {
                $list_images[0] = 'default_news.jpg';
            }

            $autres_actualites = Actualite::where('id', '<>', $news->id)->orderBy('date_actu', 'desc')->simplePaginate(5);
        }
        $page = 'actualites';

        return view('view_actualite', compact('news', 'list_images', 'autres_actualites', 'five_last_actualites', 'page'));
    }

    function allNews(Request $request)
    {
        $last_news_a_la_une = Actualite::orderBy('date_actu', 'desc')->first();
        $all_actualites = Actualite::orderBy('date_actu', 'desc')->paginate(8);
        $five_last_actualites = Actualite::orderBy('date_actu', 'desc')->take(5)->get();

        return view('list_actualites', compact('all_actualites', 'last_news_a_la_une', 'five_last_actualites'));
    }

    private function sharedSidebarData(): array
    {
        return [
            'autres_actualites' => Actualite::orderBy('date_actu', 'desc')->take(8)->get(),
            'autres_accords' => Accord::where('type', AccordType::Cooperation)->orderBy('date_signature', 'desc')->take(12)->get(),
        ];
    }

    function missionAttribution(Request $request)
    {
        return view('page_attribution_mission', $this->sharedSidebarData());
    }

    function organigrammeDCUS(Request $request)
    {
        return view('page_organigramme', $this->sharedSidebarData());
    }

    function pageMotBienvenueDirectrice(Request $request)
    {
        return view('page_mot_bienvenue', $this->sharedSidebarData());
    }

    function pageServicesDCUS(Request $request)
    {
        $services_dcus = ServiceDcus::where('active', true)->get();

        return view('page_services_dcus', array_merge($this->sharedSidebarData(), compact('services_dcus')));
    }

    function serviceDCUSDetail($service_id, $slug, Request $request)
    {
        $service_selectionne = ServiceDcus::find($service_id);
        $services_dcus = ServiceDcus::where('active', true)->get();

        return view('page_detail_service_dcus', array_merge($this->sharedSidebarData(), compact('services_dcus', 'service_selectionne')));
    }

    function getListPartenaires(Request $request)
    {
        $orderby = $request->input('orderby');
        $search = $request->input('search');
        $nb = 28;

        $list_p = Partenaire::with(['accords']);

        if (! empty($search)) {
            $list_p->where(function ($q) use ($search) {
                $q->where('intitule', 'like', "%$search%")
                    ->orWhere('slug', 'like', "%$search%")
                    ->orWhere('sigle', 'like', "%$search%")
                    ->orWhere('bp', 'like', "%$search%")
                    ->orWhere('breve_presentation', 'like', "%$search%")
                    ->orWhere('categorie_institution', 'like', "%$search%")
                    ->orWhere('categorie_partenariat', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            });
        }

        $list_p->orderBy('created_at', $orderby == 'asc' ? 'asc' : 'desc');

        $list_partenaires = $list_p->paginate($nb);

        $stat_accord_partenaires = [];
        foreach ($list_partenaires as $partenaire) {
            if (count($partenaire->accords) > 0) {
                $stat_accord_partenaires[$partenaire->intitule] = count($partenaire->accords);
            }
        }

        $page = 'partenaires';

        return view('presentation_list_partenaires', compact('list_partenaires', 'stat_accord_partenaires', 'page'));
    }

    function actualites()
    {
        $actualites = Actualite::with(['publisher'])->orderBy('created_at', 'desc')->paginate(13);
        $page = 'actualites';

        return view('actualites', compact('actualites', 'page'));
    }

    function contact()
    {
        $page = 'contact';

        return view('contact', compact('page'));
    }

    function accords(Request $request)
    {
        $orderby = strtolower((string) $request->input('sortby'));
        $n = 20;

        $accords_c = Accord::where('type', AccordType::Cadre)
            ->with(['accordsEnfants'])
            ->orderByRaw('ISNULL(document_url), document_url')
            ->orderBy('intitule', 'asc');

        if ($orderby == 'asc') {
            $accords_c->orderBy('created_at', 'asc');
        } elseif ($orderby == 'desc') {
            $accords_c->orderBy('created_at', 'desc');
        }
        $accords = $accords_c->paginate($n);

        $list_ac = Accord::where('type', AccordType::Cooperation)
            ->with(['natures'])
            ->orderByRaw('ISNULL(document_url), document_url')
            ->orderBy('intitule', 'asc');

        if ($orderby == 'asc') {
            $list_ac->orderBy('created_at', 'asc');
        } else {
            $list_ac->orderBy('created_at', 'desc');
        }
        $accords_cooperation = $list_ac->paginate($n);

        $page = 'accords';

        return view('accords_cooperation', compact('page', 'accords_cooperation', 'accords'));
    }

    function getStatAccordsPartenaire()
    {
        $list_partenaires = Partenaire::with(['accords'])->get();

        $labels_stat_partenaires = [];
        $stat_accord_partenaires = [];

        foreach ($list_partenaires as $partenaire) {
            if (count($partenaire->accords) > 0) {
                $labels_stat_partenaires[] = $partenaire->sigle;
                $stat_accord_partenaires[] = count($partenaire->accords);
            }
        }

        return response()->json(compact('stat_accord_partenaires', 'labels_stat_partenaires'));
    }

    function presentationDetailleePartenaire($id, $slug)
    {
        $nb_autres = 24;

        $partenaire = Partenaire::with(['accords', 'structuresAffiliees'])->findOrFail($id);

        $autres_accords = $partenaire->accords()->paginate($nb_autres);

        $autres_partenaires = Partenaire::withCount(['accords'])
            ->where('id', '<>', $id)
            ->orderBy('sigle')
            ->paginate(16);

        $page = 'partenaires';

        return view('detail-presentation-partenaire', compact('partenaire', 'autres_accords', 'autres_partenaires', 'page'));
    }

    /**
     * Toutes les jointures raw ci-dessous ciblent explicitement la connexion `new` : DB::table() sans
     * connexion précise tombe sur la connexion par défaut (l'ancienne base legacy), qui ne contient
     * plus ces tables depuis l'Étape 7 -- piège déjà rencontré une fois pendant les tests de ce module.
     */
    function map_accord(Request $request)
    {
        $all_accords_pays_queries = DB::connection('new')->table('accords')
            ->where('accords.type', AccordType::Cooperation->value)
            ->join('accord_partenaires', 'accord_partenaires.accord_id', '=', 'accords.id')
            ->join('partenaires', 'partenaires.id', '=', 'accord_partenaires.partenaire_id')
            ->join('pays', 'partenaires.pays_id', '=', 'pays.id')
            ->select('pays.*', DB::raw('count(*) as total_accord'))
            ->groupBy('nom_pays')
            ->get();

        $all_accords_pays = collect([]);
        $all_accords_pays_queries->groupBy('nom_pays')->each(function ($item, $key) use ($all_accords_pays) {
            $all_accords_pays->push((object) ['nom_pays' => $key, 'total_accord' => $item->sum('total_accord')]);
        });

        $all_accords_continent_queries = DB::connection('new')->table('accords')
            ->where('accords.type', AccordType::Cooperation->value)
            ->join('accord_partenaires', 'accord_partenaires.accord_id', '=', 'accords.id')
            ->join('partenaires', 'partenaires.id', '=', 'accord_partenaires.partenaire_id')
            ->join('pays', 'partenaires.pays_id', '=', 'pays.id')
            ->select('continent', DB::raw('count(*) as total_accord'))
            ->groupBy('continent')
            ->get();

        $all_accords_continent = collect([]);
        $all_accords_continent_queries->groupBy('continent')->each(function ($item, $key) use ($all_accords_continent) {
            $all_accords_continent->push((object) ['continent' => $key, 'total_accord' => $item->sum('total_accord')]);
        });

        $pays_ou_region_visualise = 'Bénin';

        if ($request->pays_visualise) {
            $pays_ou_region_visualise = $request->pays_visualise;
        } elseif ($request->region) {
            $pays_ou_region_visualise = $request->region;
        }

        session()->put('pays_ou_region_visualise', $pays_ou_region_visualise);

        $all_pays = Pays::orderBy('nom_pays', 'asc')->get();

        $partenaires_a_visualiser = [];

        if ($request->pays_visualise) {
            $partenaires_a_visualiser = Partenaire::join('pays', 'pays.id', '=', 'partenaires.pays_id')
                ->where('nom_pays', $pays_ou_region_visualise)
                ->select('partenaires.*')
                ->get();
        }

        session()->put('partenaires_a_visualiser', $partenaires_a_visualiser);

        $total_accord = Accord::where('type', AccordType::Cooperation)->count();

        $list_accord_visualises_query = DB::connection('new')->table('accords')
            ->where('accords.type', AccordType::Cooperation->value)
            ->join('accord_partenaires', 'accord_partenaires.accord_id', '=', 'accords.id')
            ->join('partenaires', 'partenaires.id', '=', 'accord_partenaires.partenaire_id')
            ->join('pays', 'pays.id', '=', 'partenaires.pays_id');

        if ($request->region) {
            $list_accord_visualises_query->where('continent', $request->region);
        } else {
            $list_accord_visualises_query->where('nom_pays', $pays_ou_region_visualise);

            if (! empty($request->partenaire_visualise)) {
                $list_accord_visualises_query->where('partenaires.id', $request->partenaire_visualise);
            }
        }

        $list_accord_visualises_query->select(['accords.intitule as intitule', 'domaine']);

        $total_accord_avec_pays_visualise = (clone $list_accord_visualises_query)->count();
        $list_accord_visualises = $list_accord_visualises_query->get();

        $page = 'cartographie';
        session()->put('list_accord_visualises', $list_accord_visualises);

        return view('visualisation-accord-map', compact(
            'pays_ou_region_visualise',
            'all_pays',
            'all_accords_pays',
            'all_accords_continent',
            'total_accord_avec_pays_visualise',
            'total_accord',
            'page'
        ));
    }

    function getAllAccordsWithPays(Request $request)
    {
        $all_accords_pays = DB::connection('new')->table('accords')
            ->where('accords.type', AccordType::Cooperation->value)
            ->join('accord_partenaires', 'accord_partenaires.accord_id', '=', 'accords.id')
            ->join('partenaires', 'partenaires.id', '=', 'accord_partenaires.partenaire_id')
            ->join('pays', 'partenaires.pays_id', '=', 'pays.id')
            ->select('pays.*', DB::raw('count(*) as total_accord'))
            ->groupBy('nom_pays')
            ->get();

        return response()->json([
            'all_accords_pays' => $all_accords_pays,
        ]);
    }

    function getPaysVisualise(Request $request)
    {
        if (! session()->has('pays_ou_region_visualise')) {
            session()->put('pays_ou_region_visualise', 'Bénin');
        }

        $pays_visualise = Pays::where('nom_pays', session()->get('pays_ou_region_visualise'))->first();

        return response()->json([
            'pays_visualise' => $pays_visualise,
        ]);
    }
}
