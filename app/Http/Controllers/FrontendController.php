<?php

namespace App\Http\Controllers;

use App\Models\AccordCadre;
use App\Models\AccordCooperation;
use App\Models\AccordCooperationPartenaireRelationship;
use App\Models\Actualite;
use App\Models\Contact;
use App\Models\EtablissementCibleAccordCooperation;
use App\Models\Partenaire;
use App\Models\Pays;
use App\Models\PivotAccordEtape;
use App\Models\Projet;
use App\Models\StructureAffilieePartenaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\File;
use App\Models\Newsletter;
use App\Models\ServiceDcus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class FrontendController extends Controller
{
    public function index(Request $request){

        if($request->isMethod('post')){
            $request->validate([
                "email"=> 'min:10|max:250|email:rfc,dns|unique:newsletters,email'
            ]);
            $email= $request->input('email');
            $data = ['email'=>$email];
            if($email && Newsletter::create($data)){
                $msg="Email envoyé avec succès. Merci !";
                $request->session()->flash('message', $msg);
            }
        }

        $all_accords_pagin = AccordCooperation::simplePaginate(10);
        // $top_accords=AccordCooperation::latest()->take(10)->get();
        $top_accords1=DB::table("accord_cooperations")
        // ->whereNull("deleted_at")
        ->latest()
        ->take(5)
        ->select("id","intitule","date_premiere_signature_accord as date_signature", "nb_vues","nb_download", DB::raw("'Accord de Coopération' as type_accord"));

        $top_accords_2=DB::table("accord_cadres")
        // ->whereNull("deleted_at")
        ->latest()
        ->take(5)
        ->select("id","intitule_accord_cadre as intitule","date_signature",DB::raw("'0' as nb_vues"),DB::raw("'0' as nb_download"),DB::raw("'Accord Cadre' as type_accord"));

        $top_accords = $top_accords1->union($top_accords_2);

        $top_accords = $top_accords->orderBy("date_signature","desc")->get();

       

        $all_actualites = Actualite::orderBy("date_actu","desc")->take(20)->get()??[];
        $all_actualites_affichees = Actualite::orderBy("date_actu","desc")->take(8)->get();

        $tab_images = [];

        foreach ($all_actualites as $key => $news) {


            $list_images = explode(",", $news->images);

            $tab_images[] = [
                "titre_actualite"=>$news->titre_actualite,
                "image"=>$list_images[0]!=""? $list_images[0]: "default_news.jpg",
                "contenu"=>$news->resume_actu,
                "view_route"=>route("viewNews",["id"=>$news->id,"slug"=>$news->slug])
            ] ;
        }

        $nb_partenaires = Partenaire::count();
        $nb_sous_structures = StructureAffilieePartenaire::count();
        $nb_accord_cooperation = AccordCooperation::count();
        $nb_projets = Projet::count();
        $nb_acccord_cadre = AccordCooperation::where("nature_accord","Accord Cadre de Coopération")->count();

        //Les partenaires dont nous allons afficher les logos sur la page d'accueil
        $partenaires_a_la_une = Partenaire::whereNotNull("logo")
        ->where("a_la_une",1)->orderby('sigle','DESC')->limit(12)->get();
        
        $page="home";
        return view("accueil_frontend", compact(
            "all_accords_pagin",
            "all_actualites",
            "tab_images",
            "all_actualites_affichees",
            "nb_partenaires",
            "nb_sous_structures",
            "nb_accord_cooperation",
            "nb_projets",
            "nb_acccord_cadre",

            "top_accords",
            'page',
            'partenaires_a_la_une'
            )
        );
    }


    /**
     *
     */

    function statistique_an(Request $request){

        /**
         * Nombre d'accords par année
         */

        $labels_an = [];
        $data_an = [];

        $connection = config('database.default');

        $driver = config("database.connections.{$connection}.driver");

        if($driver =="pgsql"){

            $list_accords_an = DB::table('accord_cooperations')
            ->select(DB::raw("count(*)"), DB::raw("date_part('year', date_signature) as annee"))
            ->groupBy("annee")
            ->get();

        }
        else
        {
            $list_accords_an = DB::table('accord_cooperations')
            ->select(DB::raw("count(*) as count"), DB::raw("year(date_signature) as annee"))
            ->groupBy("annee")
            ->get();
        }


        foreach ($list_accords_an as $key => $accord) {

            $labels_an[] = $accord->annee;
            $data_an[] = $accord->count;
        }

        return response()->json(
            compact("labels_an","data_an")
        );
    }


    /**
     * Rechercher
     */
    function rechercher_accord(Request $request){

        $all_recherche_resultats = [];
        $all_recherche_cadres=[];
        $type=[];
        if($request->action){

            $type_accord = $request->type_document;
            $date_debut = $request->date_debut;
            $date_fin = $request->date_fin;
            $q = $request->q;
            $nb=12;

            if($type_accord == "accord_cooperation"){
                $type="cooperation";
                if($date_debut== null){

                    if($date_fin == null){

                    if($q == null){
                        $all_recherche_resultats = AccordCooperation::simplePaginate($nb);
                    }
                    else
                    {
                        $all_recherche_resultats = AccordCooperation::where("intitule","like",DB::raw("'%".$q."%'"))
                        ->simplePaginate($nb);

                        // dd($all_recherche_resultats->toSql(),$q);
                    }
                }
                else{ //else de Date fin

                        if($q == null){
                                $all_recherche_resultats = AccordCooperation::where("date_signature","<=",$date_fin)
                                ->simplePaginate($nb);
                        }
                        else{
                            $all_recherche_resultats = AccordCooperation::where("date_signature","<=",$date_fin)
                            ->where("intitule","like",DB::raw("'%".$q."%'"))
                            ->simplePaginate($nb);
                        }
                    }
                }
                    else // else de date debut
                    {
                        if($date_fin == null){

                            if($q == null){

                                $all_recherche_resultats = AccordCooperation::where("date_signature",">=",$date_debut)
                                ->simplePaginate(10);
                            }
                            else{

                                $all_recherche_resultats = AccordCooperation::where("date_signature",">=",$date_debut)
                                ->where("intitule","like",DB::raw("'%".$q."%'"))
                                ->simplePaginate(10);
                            }


                            }
                            else{

                                if($q == null){

                                    $all_recherche_resultats = AccordCooperation::whereBetween("date_signature",[$date_debut, $date_fin])
                                    ->simplePaginate(10);
                                }
                                else{

                                    $all_recherche_resultats = AccordCooperation::whereBetween("date_signature",[$date_debut, $date_fin])
                                    ->where("intitule","like",DB::raw("'%".$q."%'"))
                                    ->simplePaginate($nb);
                                }
                            }
                }
            }else{
                //ACCORDS CADRES
                $type="cadre";

                if($date_debut== null){

                    if($date_fin == null){

                    if($q == null){
                        $all_recherche_cadres = AccordCadre::simplePaginate($nb);
                    }
                    else
                    {
                        $all_recherche_cadres = AccordCadre::where("intitule_accord_cadre",
                        "like",DB::raw("'%".$q."%'"))
                        ->simplePaginate($nb);
                    }
                }
                else{ //else de Date fin

                        if($q == null){
                                $all_recherche_cadres = AccordCadre::where("date_signature","<=",$date_fin)
                                ->simplePaginate($nb);
                        }
                        else{
                            $all_recherche_cadres = AccordCadre::where("date_signature","<=",$date_fin)
                            ->where("intitule_accord_cadre","like",DB::raw("'%".$q."%'"))
                            ->simplePaginate($nb);
                        }
                    }
                }
                    else // else de date debut
                    {
                        if($date_fin == null){

                            if($q == null){

                                $all_recherche_cadres = AccordCadre::where("date_signature",">=",$date_debut)
                                ->simplePaginate(10);
                            }
                            else{

                                $all_recherche_cadres = AccordCadre::where("date_signature",">=",$date_debut)
                                ->where("intitule_accord_cadre","like",DB::raw("'%".$q."%'"))
                                ->simplePaginate(10);
                            }


                            }
                            else{

                                if($q == null){

                                    $all_recherche_cadres =
                                    AccordCadre::whereBetween("date_signature",[$date_debut, $date_fin])
                                    ->simplePaginate(10);
                                }
                                else{

                                    $all_recherche_cadres =
                                    AccordCadre::whereBetween("date_signature",[$date_debut, $date_fin])
                                    ->where("intitule_accord_cadre","like",DB::raw("'%".$q."%'"))
                                    ->simplePaginate($nb);
                                }
                            }
                }
            }



        }

        $page="accords";
        return view("rechercher_accord", compact("all_recherche_resultats","all_recherche_cadres","type"));
    }



    public function sendContact(Request $request){
        $request->validate([
            "nom"=>"required|min:2|max:250",
            "objet"=>"required|min:2|max:250",
            "email"=> 'min:10|max:250|email:rfc,dns',
            "message"=>"required|min:5|max:20000"
        ]);

        $requestData=$request->all();
		
	    $nom = $request->input('nom');
        $email = $request->input('email');
        $objet = $request->input('objet');
        $message = $request->input('message');
        $signature="\nPLATEFORME DE GESTION DES ACCORDS DE COOPÉRATION UNIVERSITAIRE ET SCIENTIFIQUE -  BENIN 
        \n";
        $url="https://cooperation-universitaire.bj";
        // Formater le contenu du courriel
        $titre1 = "NOUVEAU MESSAGE DU FORMULAIRE CONTACT\n\n";
        $titre2 = "VOTRE MESSAGE ENVOYÉ  SUR LE FORMULAIRE CONTACT DE LA PLATEFORME - DCUS:\n\n";
        $contenuCourriel = "Nom et prénom(s): $nom\n";
        $contenuCourriel .= "Email: $email\n";
        $contenuCourriel .= "Objet: $objet\n\n";
        $contenuCourriel .= "Message:\n$message\n\n";
        $contenuCourriel .= "______________________________________________________________________________________________\n$signature";
        $contenuCourriel .= "$url\n";
        $msg_admin=$titre1."".$contenuCourriel;
        $msg_user=$titre2."".$contenuCourriel;
        // Envoyer le courriel à l'administrateur
        Mail::raw($msg_admin, function ($message) {
            $message->to('secretariat.dcus@gouv.bj')->subject('Nouveau message du formulaire contact');
        });

        // Envoyer une réponse à l'utilisateur
        // Vous pouvez personnaliser le contenu du courriel et le destinataire en fonction de vos besoins
        Mail::raw($msg_user, function ($message) use ($email) {
            $message->to($email)->subject('Confirmation de réception du formulaire');
        });
        $send=Contact::create($requestData);
        if($send){
        $request->session()->flash('info', 'Message envoyé avec succès !');

            return redirect()->to(url('contact?send=yes'));
        }
        return redirect()->back();
    }
    public function DownloadAccordCooperation($id,$slug){

        $accord=AccordCooperation::findOrFail($id);
        $temps=1*60*60*24*365;
        //dd($id);
        $var="accord_coop_downl_$id";
        $tab_accord_down=isset($_COOKIE[$var])?$_COOKIE[$var]:null;
        //dd($tab_accord_down);
        $fichier=public_path($accord->url_download_accord);
        $fichier="storage/files/accord_cooperation/".$accord->document;
        $fichier_orig=(public_path("storage/files/accord_cooperation/".$accord->document));
        //$hasPDF = Storage::disk('local')->exists($fichier_orig);
       // $fichier_orig="C:/Users/ETEKA Wilfried/Documents/GitHub/projet-accord-new-laravel-7-marche/public/storage/files/accord_cooperation/AC_CoteOpale.pdf";
       // $fichier_orig=public_path("storage/files/accord_cooperation/AC_CoteOpale.pdf");

      // dd($fichier_orig);
        //$existe=File::exists($fichier_orig);
        $existe=is_file($fichier_orig);
       // dd($existe);
       // dd($fichier);
       $nom_fichier="Accord-coopération-".substr(Str::slug($accord->intitule),0,50)."-DOCUS-".date('d-m-Y-H\H-i').'.pdf';

       $fdown=public_path()."/".$fichier;

       $headers = array(
           'Content-Type: application/pdf',
         );
         if($existe){
             if($id!=$tab_accord_down){

                    setcookie($var,$id,time() + $temps);
                    AccordCooperation::where('id',$id)->increment("nb_download",1);

                }
                return Response::download($fdown, $nom_fichier, $headers);


        }else{
            abort(404);
        }
    }
    public function DownloadAccordCadre($id,$slug){

        $accord=AccordCadre::findOrFail($id);
        
        $temps=1*60*60*24*365;
        //dd($accord);
        $var="accord_cadre_downl_$id";
        $tab_accord_down=isset($_COOKIE[$var])?$_COOKIE[$var]:null;
        
        $fichier=public_path($accord->url_download_accord);
        $fichier="storage/files/accord_cooperation/".$accord->document;
        $fichier_orig=(asset("storage/files/accord_cadre/".$accord->document));
        
        $existe=is_file($fichier_orig);
        
       $nom_fichier="Accord-cadre-".substr(Str::slug($accord->intitule),0,50)."-DOCUS-".date('d-m-Y-H\H-i').'.pdf';

       $fdown=public_path()."/".$fichier;

       $headers = array(
           'Content-Type: application/pdf',
         );
         if($existe){
             if($id!=$tab_accord_down){

                    setcookie($var,$id,time() + $temps);
                    //AccordCadre::where('id',$id)->increment("nb_download",1);

                }
                return Response::download($fdown, $nom_fichier, $headers);


        }else{
            abort(404);
        }
    }
    public function viewAccordCadre(Request $request,$id){

    }
    public function viewAccordCooperation(Request $request,$id){



        $accord_cooperation = AccordCooperation::with([
            "partenaire_beninois",
            "relationship_etablissement_partenaire_beninois",
            "etablissement_cible_accord_cooperation",
            "etablissement_cible_accord_cooperation.partenaireAffilie",
            "partenaires",
            "activitesHorsProjet",
            "listProjetsAccord",
            "accord_cadre",
            "etapesAccords"
        ])
        ->findOrFail($id);

        $temps=1*60*60*24*365;
        $var='accord_coop'.$id;
        $tab_accord_cookie=isset($_COOKIE[$var])?$_COOKIE[$var]:null;
        if($id!=$tab_accord_cookie){
            AccordCooperation::where('id',$id)->increment("nb_vues",1);
            setcookie($var,$id,time() + $temps);
        }




        $autres_accords = AccordCooperation::orderBy("date_signature","desc")->paginate(12);
        $table_list_partenaires = [];
        $list_structures_beneificaires  = [];

        if($accord_cooperation != null){

            $list_partenaires = $accord_cooperation->partenaires;



        foreach ($list_partenaires as $key => $partenaire) {


            $etape_accord = PivotAccordEtape::
            join("etape_accords","etape_accords.id","=", "pivot_accord_etapes.etape_accord_id")
            ->where("accord_id", $accord_cooperation->id)
            ->where("partenaire_id", $partenaire->id)
            ->where("active","oui")
            ->first();

            if($etape_accord != null){

                $table_list_partenaires[] = $partenaire->nom_structure ." ( ".$etape_accord->intitule. ($etape_accord->info?" ( ".$etape_accord->info." )":"")." depuis le ".date("d/m/Y", strtotime($etape_accord->date_etape_accord))." )";

            }
            else
            {

                $table_list_partenaires[] = $partenaire->nom_structure;
            }
        }






        $list_structures_beneficiairses = $accord_cooperation->etablissement_cible_accord_cooperation;
        foreach ($list_structures_beneficiairses as $key => $etabl) {


            $partenaire ="Tous les partenaires";

            if(!empty($etabl->partenaire_id)){

                $p = Partenaire::find($etabl->partenaire_id);

                $partenaire = $p->nom_structure;
            }

            $list_structures_beneificaires[]= $etabl->nom_structure." (".$partenaire.")";

        }

        $list_etabl_cibles_extras = EtablissementCibleAccordCooperation::where("structure_affiliee_partenaire_id",0)
        ->where("accord_cooperation_id",$accord_cooperation->id)
        ->get();

        foreach ($list_etabl_cibles_extras as $key => $etabl) {


            $partenaire ="Tous les partenaires";

            if(!empty($etabl->partenaire_id)){

                $p = Partenaire::find($etabl->partenaire_id);

                $partenaire = $p->nom_structure;
            }

            $list_structures_beneificaires[]= $etabl->appellation." (".$partenaire.")";

        }


        $autres_accords = AccordCooperation::orderBy("date_signature","desc")
        ->where("id","<>",$accord_cooperation->id)->paginate(12);

        }

        $page="accords";

        return view("presentation_accord_cooperation",
        compact("page","accord_cooperation","table_list_partenaires","list_structures_beneificaires","autres_accords"));
    }


    function typeAccordCooperation($id, $slug){
        dd('/');
    }

    function viewNews($id, $slug){


        $news = Actualite::with("publisher")->find($id);

        $list_images = [];

        $autres_actualites = Actualite::orderBy("date_actu","desc")->simplePaginate(5);
        $five_last_actualites = Actualite::orderBy("date_actu","desc")->take(5)->get();


        if($news != null){

            $list_images = explode(",",$news->images);

            if(count($list_images) == 1 && $list_images[0] == ""){

                $list_images[0] = "default_news.jpg";
            }

            $autres_actualites = Actualite::where("id","<>", $news->id)->orderBy("date_actu","desc")->simplePaginate(5);
        }
        $page="actualites";
        return view("view_actualite", compact("news","list_images","autres_actualites","five_last_actualites","page"));
    }


    function allNews(Request $request){


        $last_news_a_la_une = Actualite::orderBy("date_actu","desc")->first();

        $all_actualites = Actualite::orderBy("date_actu","desc")->paginate(8);
        $five_last_actualites = Actualite::orderBy("date_actu","desc")->take(5)->get();

        return view("list_actualites",compact("all_actualites","last_news_a_la_une","five_last_actualites"));
    }


    function missionAttribution(Request $request){


        $autres_actualites = Actualite::orderBy("date_actu","desc")->take(8)->get();
        $autres_accords = AccordCooperation::orderBy("date_signature","desc")->take(12)->get();

        return view("page_attribution_mission",compact("autres_actualites","autres_accords"));
    }

    function organigrammeDCUS(Request $request){


        $autres_actualites = Actualite::orderBy("date_actu","desc")->take(8)->get();
        $autres_accords = AccordCooperation::orderBy("date_signature","desc")->take(12)->get();

        return view("page_organigramme",compact("autres_actualites","autres_accords"));
    }

    function pageMotBienvenueDirectrice(Request $request){


        $autres_actualites = Actualite::orderBy("date_actu","desc")->take(8)->get();
        $autres_accords = AccordCooperation::orderBy("date_signature","desc")->take(12)->get();

        return view("page_mot_bienvenue",compact("autres_actualites","autres_accords"));
    }

    function pageServicesDCUS(Request $request){


        $autres_actualites = Actualite::orderBy("date_actu","desc")->take(8)->get();
        $autres_accords = AccordCooperation::orderBy("date_signature","desc")->take(12)->get();

        $services_dcus = ServiceDcus::where("active",1)->get();

        return view("page_services_dcus",compact("autres_actualites","autres_accords","services_dcus"));
    }

    function serviceDCUSDetail($service_id, $slug, Request $request){


        $service_selectionne = ServiceDcus::find($service_id);


        $autres_actualites = Actualite::orderBy("date_actu","desc")->take(8)->get();
        $autres_accords = AccordCooperation::orderBy("date_signature","desc")->take(12)->get();

        $services_dcus = ServiceDcus::where("active",1)->get();

        return view("page_detail_service_dcus",compact("autres_actualites","autres_accords","services_dcus","service_selectionne"));
    }


    function getListPartenaires(Request $request){

        $orderby=$request->input('orderby');
        $search=$request->input('search');
        $nb=28;
        
        if(!empty($search)){
            $list_p = Partenaire::with([
                "accordsCooperations"
            ])->where('nom_structure', 'LIKE', "%$search%")
            ->orWhere('slug', 'LIKE', "%$search%")
            ->orWhere('sigle', 'LIKE', "%$search%")
            ->orWhere('bp', 'LIKE', "%$search%")
            ->orWhere('breve_presentation', 'LIKE', "%$search%")
            ->orWhere('categorie_partenaire', 'LIKE', "%$search%")
            ->orWhere('type_partenaire', 'LIKE', "%$search%")
            ->orWhere('email', 'LIKE', "%$search%")
            ->orWhere('logo', 'LIKE', "%$search%")
            ->orWhere('statut', 'LIKE', "%$search%");;
        }else{
            $list_p = Partenaire::with([
            "accordsCooperations"
        ]);
        }
        
        if($orderby=='asc'){
            $list_p=$list_p->orderBy('created_at', 'ASC');
        }else{
            $list_p=$list_p->orderBy('created_at', 'DESC');
        }

        $list_partenaires=$list_p->paginate($nb);


        $stat_accord_partenaires = [];

        foreach ($list_partenaires as $key => $partenaire) {

            if( count($partenaire->accordsCooperations) > 0){

                $stat_accord_partenaires[$partenaire->nom_structure] = count($partenaire->accordsCooperations);
            }

        }
        //page en cours
        $page="partenaires";
        return view("presentation_list_partenaires",compact("list_partenaires","stat_accord_partenaires",'page'));
    }
    function actualites(){

        $actualites = Actualite::with([
            "publisher"
        ])
        ->orderBy("created_at","desc")
        ->paginate(13);
       //dd($actualites);
        //page en cours
        $page="actualites";
        return view("actualites",compact("actualites",'page'));
    }


    function contact(){
        $page="contact";
        return view('contact',compact('page'));
    }

    function accords(Request $request){

        $orderby=strtolower($request->input('sortby'));
        $type=strtolower($request->input('section'));
        $n=20;

        $accords_c = AccordCadre::with([
            "listAccordsCooperation"
        ])->orderByRaw("ISNULL(document), document")->orderBy('intitule_accord_cadre', 'asc');

        if($orderby=='asc'){
            $accords_c=$accords_c->orderBy('created_at', 'ASC');
        }elseif($orderby=='desc'){
            $accords_c=$accords_c->orderBy('created_at', 'DESC');
        }
        //accords
        $accords= $accords_c->paginate($n);

        $list_ac = AccordCooperation::with([
                "nature_accord"
        ])->orderByRaw("ISNULL(document), document")->orderBy('intitule', 'asc');

        if($orderby=='asc'){
            $list_ac=$list_ac->orderBy('created_at', 'ASC');
        }else{
            $list_ac=$list_ac->orderBy('created_at', 'DESC');
        }
        $accords_cooperation=$list_ac->paginate($n);
      //  dd($accords_cooperation);

        //$autres_partenaires = Partenaire::paginate(8);
        $page="accords";
        return view('accords_cooperation',
            compact('page','accords_cooperation','accords',)
        );
    }
    function getStatAccordsPartenaire(){

        $list_partenaires = Partenaire::with([
            "accordsCooperations"
        ])
        ->get();


        $labels_stat_partenaires = [];
        $stat_accord_partenaires = [];

        foreach ($list_partenaires as $key => $partenaire) {

            if( count($partenaire->accordsCooperations) > 0){

                $labels_stat_partenaires[] = $partenaire->sigle;
                $stat_accord_partenaires[] = count($partenaire->accordsCooperations);
            }

        }


        return response()->json(compact("stat_accord_partenaires","labels_stat_partenaires"));
    }

    /**
     *
     */
    function presentationDetailleePartenaire($id,$slug){
        $nb_autres=24;
        $partenaire = Partenaire::with([
                "accordsCooperations",
                "listStructuresAffiliees"
        ])
        ->findOrFail($id);

        $autres_accords = $partenaire->accordsCooperations()->paginate($nb_autres);

        $autres_partenaires = Partenaire::withCount([
            "accordsCooperations"
        ])->where("id","<>",$id)->orderBy('sigle')
        ->paginate(16);
        //page en cours
        $page="partenaires";
        return view("detail-presentation-partenaire",compact("partenaire","autres_accords","autres_partenaires",'page'));
    }


    function map_accord(Request $request){


        // $all_accords_pays = DB::table('accord_cooperations')
        // ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
        // ->join("partenaires","partenaires.id","=","accord_cooperation_partenaire_relationships.partenaire_id")
        // ->join("pays","partenaires.pays_id","=","pays.id")
        // ->select("pays.*",DB::raw("count(*) as total_accord"))
        // ->groupBy("nom_pays")
        // ->get();

        $all_accords_pays_queries = DB::table('accord_cooperations')
        ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
        ->join("partenaires","partenaires.id","=","accord_cooperation_partenaire_relationships.partenaire_id")
        ->join("pays","partenaires.pays_id","=","pays.id")
        ->select("pays.*",DB::raw("count(*) as total_accord"))
        ->groupBy("nom_pays")->get();

        // $all_accords_pays_2 = DB::table('accord_cadres')
        // ->where("type_partie","pays")
        // ->join("pays","accord_cadres.identifiant_partie","=","pays.id")
        // ->select("pays.*",DB::raw("count(*) as total_accord"))
        // ->groupBy("nom_pays");
        

        // $all_accords_pays_queries = $all_accords_pays_1->union($all_accords_pays_2)->get();
        $all_accords_pays = collect([]);

        $all_accords_pays_queries->groupBy('nom_pays')->map(function ($item, $key) use ($all_accords_pays) {
            $all_accords_pays->push((object)['nom_pays' => $key, 'total_accord' => $item->sum('total_accord')]);
        });



        // $all_accords_continent = DB::table('accord_cooperations')
        // ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
        // ->join("partenaires","partenaires.id","=","accord_cooperation_partenaire_relationships.partenaire_id")
        // ->join("pays","partenaires.pays_id","=","pays.id")
        // ->select("continent",DB::raw("count(*) as total_accord"))
        // ->groupBy("continent")
        // ->get();

        $all_accords_continent_queries = DB::table('accord_cooperations')
        ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
        ->join("partenaires","partenaires.id","=","accord_cooperation_partenaire_relationships.partenaire_id")
        ->join("pays","partenaires.pays_id","=","pays.id")
        ->select("continent",DB::raw("count(*) as total_accord"))
        ->groupBy("continent")
        ->get();

        // $all_accords_continent_2 = DB::table('accord_cadres')
        // ->where("type_partie","pays")
        // ->join("pays","accord_cadres.identifiant_partie","=","pays.id")
        // ->select("continent",DB::raw("count(*) as total_accord"))
        // ->groupBy("continent");

        // $all_accords_continent_queries = $all_accords_pays_1->union($all_accords_pays_2)->get();
        $all_accords_continent = collect([]);

        $all_accords_continent_queries->groupBy('continent')->map(function ($item, $key) use ($all_accords_continent) {
            $all_accords_continent->push((object)['continent' => $key, 'total_accord' => $item->sum('total_accord')]);
        });



        $pays_ou_region_visualise = "Bénin";

        if($request->pays_visualise){

            $pays_ou_region_visualise = $request->pays_visualise;
        }
        elseif($request->region){

            $pays_ou_region_visualise = $request->region;
        }

        session()->put("pays_ou_region_visualise",$pays_ou_region_visualise);

        $all_pays = Pays::orderBy("nom_pays","asc")->get();

        $partenaires_a_visualiser=[];

        if($request->pays_visualise){

            $partenaires_a_visualiser = Partenaire::join("pays","pays.id","=","partenaires.pays_id")
            ->where("nom_pays",$pays_ou_region_visualise)
            ->select("partenaires.*")
            ->get();
        }



        session()->put("partenaires_a_visualiser",$partenaires_a_visualiser);

        $total_accord = AccordCooperation::count();


        $total_accord_avec_pays_visualise=0;

        // if($request->pays_visualise && $pays_ou_region_visualise){

        //     $total_accord_avec_pays_visualise = DB::table('accord_cooperations')
        //     ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
        //     ->join("partenaires","partenaires.id","=","accord_cooperation_partenaire_relationships.partenaire_id")
        //     ->join("pays","partenaires.pays_id","=","pays.id")
        //     ->where("nom_pays",$pays_ou_region_visualise)
        //     ->count();
        // }
        // elseif($request->region){

        //     $total_accord_avec_pays_visualise = DB::table('accord_cooperations')
        //     ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
        //     ->join("partenaires","partenaires.id","=","accord_cooperation_partenaire_relationships.partenaire_id")
        //     ->join("pays","partenaires.pays_id","=","pays.id")
        //     ->where("continent",$pays_ou_region_visualise)
        //     ->count();


        // }
        // else{

        //     $total_accord_avec_pays_visualise = AccordCooperation::count();
        // }




    $list_accord_visualises = [];

    if(empty($request->partenaire_visualise) ){

        // $list_accord_visualises =  DB::table('accord_cooperations')
        // ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
        // ->join("partenaires","partenaires.id","=","accord_cooperation_partenaire_relationships.partenaire_id")
        // ->join("pays","pays.id","=","partenaires.pays_id")
        // ->where("nom_pays",$pays_ou_region_visualise)
        // ->select("accord_cooperations.*");
        // ->get();

        $list_accord_visualises =  DB::table('accord_cooperations')
        ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
        ->join("partenaires","partenaires.id","=","accord_cooperation_partenaire_relationships.partenaire_id")
        ->join("pays","pays.id","=","partenaires.pays_id")
        ->where("nom_pays",$pays_ou_region_visualise)
        ->select(["accord_cooperations.intitule as intitule","domaine"]);

        // $list_accord_visualises_2 =  DB::table('accord_cadres')
        // ->where("type_partie","pays")
        // ->join("pays","pays.id","=","accord_cadres.identifiant_partie")
        // ->where("nom_pays",$pays_ou_region_visualise)
        // ->select(["intitule_accord_cadre as intitule",DB::raw("'Accord Cadre' as domaine")]);

        // $list_accord_visualises = $list_accord_visualises_1->union($list_accord_visualises_2);
    }
    else
    {
        // $list_accord_visualises =  DB::table('accord_cooperations')
        // ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
        // ->join("partenaires","partenaires.id","=","accord_cooperation_partenaire_relationships.partenaire_id")
        // ->join("pays","pays.id","=","partenaires.pays_id")
        // ->where("nom_pays",$pays_ou_region_visualise)
        // ->where("partenaires.id",$request->partenaire_visualise)
        // ->select("accord_cooperations.*");

        $list_accord_visualises =  DB::table('accord_cooperations')
        ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
        ->join("partenaires","partenaires.id","=","accord_cooperation_partenaire_relationships.partenaire_id")
        ->join("pays","pays.id","=","partenaires.pays_id")
        ->where("nom_pays",$pays_ou_region_visualise)
        ->where("partenaires.id",$request->partenaire_visualise)
        ->select(["accord_cooperations.intitule as intitule","domaine"]);

        // $list_accord_visualises_2 =  DB::table('accord_cadres')
        // ->where("type_partie","pays")
        // ->join("pays","pays.id","=","accord_cadres.identifiant_partie")
        // ->where("nom_pays",$pays_ou_region_visualise)
        // ->select(["intitule_accord_cadre as intitule",DB::raw("'Accord Cadre' as domaine")]);

        // $list_accord_visualises = $list_accord_visualises_1->union($list_accord_visualises_2);
    }



    //selection s'il s'agit de continent
    if($request->region){

        // $list_accord_visualises =  DB::table('accord_cooperations')
        // ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
        // ->join("partenaires","partenaires.id","=","accord_cooperation_partenaire_relationships.partenaire_id")
        // ->join("pays","pays.id","=","partenaires.pays_id")
        // ->where("continent",$request->region)
        // ->select("accord_cooperations.*");


        $list_accord_visualises =  DB::table('accord_cooperations')
        ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
        ->join("partenaires","partenaires.id","=","accord_cooperation_partenaire_relationships.partenaire_id")
        ->join("pays","pays.id","=","partenaires.pays_id")
        ->where("continent",$request->region)
        ->select(["accord_cooperations.intitule as intitule","domaine"]);
        

        // $list_accord_visualises_2 =  DB::table('accord_cadres')
        // ->where("type_partie","pays")
        // ->join("pays","pays.id","=","accord_cadres.identifiant_partie")
        // ->where("continent",$request->region)
        // ->select(["intitule_accord_cadre as intitule",DB::raw("'Accord Cadre' as domaine")]);

        // $list_accord_visualises = $list_accord_visualises_1->union($list_accord_visualises_2);
    }

    $total_accord_avec_pays_visualise = $list_accord_visualises->count();

    $list_accord_visualises = $list_accord_visualises->get();
     //page en cours
     $page="cartographie";
    session()->put("list_accord_visualises",$list_accord_visualises);

        return view("visualisation-accord-map",compact("pays_ou_region_visualise", "all_pays","all_accords_pays","all_accords_continent","total_accord_avec_pays_visualise","total_accord","page"));
    }

    /**
     * Liste des pays avec total des accords signés
     */
    function getAllAccordsWithPays(Request $request){

        $all_accords_pays = DB::table('accord_cooperations')
        ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
        ->join("partenaires","partenaires.id","=","accord_cooperation_partenaire_relationships.partenaire_id")
        ->join("pays","partenaires.pays_id","=","pays.id")
        ->select("pays.*",DB::raw("count(*) as total_accord"))
        ->groupBy("nom_pays")
        ->get();


        return response()->json([
            "all_accords_pays"=>$all_accords_pays
        ]);
    }

    /**
     * selectionne le pays de visualisation
     */
    function getPaysVisualise(Request $request){

        if(!session()->has("pays_ou_region_visualise")){

                session()->put("pays_ou_region_visualise","Bénin");
        }

        $pays_visualise = Pays::where("nom_pays",session()->get("pays_ou_region_visualise"))->first();

        return response()->json([
            "pays_visualise"=>$pays_visualise
        ]);

    }
}
