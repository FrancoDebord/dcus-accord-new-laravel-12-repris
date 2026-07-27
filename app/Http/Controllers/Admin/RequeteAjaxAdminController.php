<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\AccordCooperation;
use App\Models\AccordCooperationPartenaireRelationship;
use App\Models\ActionProjet;
use App\Models\ActiviteHorsProjet;
use App\Models\ActiviteHorsProjetParticipant;
use App\Models\EtablissementCibleAccordCooperation;
use App\Models\EtapeAccord;
use App\Models\ObjectifSpecifique;
use App\Models\Partenaire;
use App\Models\PivotAccordEtape;
use App\Models\PivotAccordNatureAccord;
use App\Models\Projet;
use App\Models\RepartitionCoutProjet;
use App\Models\ResultatAttendu;
use App\Models\StructureAffilieePartenaire;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Notifications\Action;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpParser\Node\Stmt\TryCatch;

class RequeteAjaxAdminController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware("auth");
    }

    public function softDeletePartenaire(Request $request){

        $partenaire = Partenaire::find($request->id_partenaire);

        if (! $partenaire || ! $request->user()->can('delete', $partenaire)) {
            return response()->json(["message" => "Action non autorisée"], 403);
        }

        $partenaire->delete();

        return response()->json([
            "message"=>"suppression effectuée avec succès",
        ]);
    }

    /**
     * Une "structure affiliée" est un Partenaire avec partenaire_parent_id
     * renseigné (Phase 3 §2) - RBAC "structure_affiliee_partenaire", distinct
     * de "partenaires" bien que porté par le même modèle (cf. Étape 9 module 2).
     */
    public function softDeleteStructureAffiliee(Request $request){

        $structure = Partenaire::find($request->id_structure);

        if (! $structure
            || ! $request->user()->hasPermission('structure_affiliee_partenaire', 'delete')
            || ! $request->user()->peutGererPartenaire($structure)) {
            return response()->json(["message" => "Action non autorisée"], 403);
        }

        $structure->delete();

        return response()->json([
            "message"=>"suppression effectuée avec succès",
        ]);
    }


    /**
     * renvoie slug
     */

        function slugify(Request $request){

            return Str::slug($request->texte);
        }


    function getListEtablissementByPartenaireId(Request $request){

        $id_partenaire = $request->id_partenaire;

        $list_etablissements = null ;

        if(empty($id_partenaire)){

            if(session()->has("list_partenaires_accord_ids")){

                $list_ids_partenaires = session()->get("list_partenaires_accord_ids");

                
                // $list_etablissements = StructureAffilieePartenaire::whereIn("partenaire_id",$list_ids_partenaires)->get();
                $list_etablissements = Partenaire::whereIn("partenaire_parent",$list_ids_partenaires)->get();
            }
            else
            {
                $list_etablissements = Partenaire::whereNotNull("partenaire_parent");
                // $list_etablissements = StructureAffilieePartenaire::all();
            }

        }
        else{

            $list_etablissements = Partenaire::where("partenaire_parent",$id_partenaire)->get();
            // $list_etablissements = StructureAffilieePartenaire::where("partenaire_id",$id_partenaire)->get();
        }

        return response()->json([
            "list_etablissements"=>$list_etablissements,
            "message"=>"ok"
        ]);
    }

    function getListEtablissementByPartenaireIdIndexAccord(Request $request){

        $id_partenaire = $request->id_partenaire;

        $list_etablissements = null ;


            $list_etablissements = Partenaire::where("partenaire_parent",$id_partenaire)->get();
            // $list_etablissements = StructureAffilieePartenaire::where("partenaire_id",$id_partenaire)->get();

        return response()->json([
            "list_etablissements"=>$list_etablissements,
            "message"=>"ok"
        ]);
    }


    /**
     * Enregistrer liste partenaires accord
     */
    function saveListePartenairesAccord(Request $request){

        $id_partenaire = $request->id_partenaire;
        $date_signature = $request->date_signature;
        $information_additionnelle = $request->information_additionnelle;

        $id_etape = $request->etape_accord;


        $etape_accord=EtapeAccord::find($id_etape);

        $partenaire = null;

        $date_time_signature = new DateTime($date_signature);
        $date_now = new DateTime("now");

        $date_time_signature = new DateTime($date_signature);

        $date_time_information_additionnelle="";

        try{

            $date_time_information_additionnelle = new DateTime($information_additionnelle); //au cas où il s'agirait d'une date, à verifier
        }catch(Exception $error){


        }
        $date_now = new DateTime("now");

        if($date_now < $date_time_signature){

            $message = "La date de signature ne doit pas dépasser aujourd'hui";
        }
        elseif(false){ //ici, on veut si information additionnelle est une date, et si c'est bien inférieur ou egal a la date d'aujourd'hui


        }
        else
        {

            if(session()->has("list_partenaires_accord")){

                if(!in_array($id_partenaire,session()->get("list_partenaires_accord_ids"))){


                    $list_partenaires_accord = session()->get("list_partenaires_accord");

                    $list_partenaires_accord[]=["id"=>$id_partenaire,"date_signature"=>$date_signature,"etape_accord"=>$etape_accord];

                    session()->put("list_partenaires_accord",$list_partenaires_accord);
                    session()->push("list_partenaires_accord_ids",$id_partenaire);

                    $partenaire = Partenaire::with("pays")->find($id_partenaire);
                    $partenaire->date_signature=$date_signature;
                    $partenaire->information_additionnelle=$information_additionnelle;
                    $partenaire->etape_accord=$etape_accord;

                    session()->push("list_partenaires_accord_objet",$partenaire);

                }
                else
                {
                    $message="Ce partenaire est déjà pris...";
                }


            }
            else{

                session()->put("list_partenaires_accord",[["id"=>$id_partenaire,"date_signature"=>$date_signature]]);
                session()->put("list_partenaires_accord_ids",[$id_partenaire]);
                $partenaire = Partenaire::with("pays")->find($id_partenaire);
                $partenaire->date_signature=$date_signature;
                $partenaire->information_additionnelle=$information_additionnelle;
                $partenaire->etape_accord=$etape_accord;


                session()->put("list_partenaires_accord_objet",[$partenaire]);

            }
        }




        return response()->json([

            "message"=>$message ??"ok",
            "list_partenaires_accord"=>session()->get("list_partenaires_accord")??[],
            "list_partenaires_accord_ids"=>session()->get("list_partenaires_accord_ids")??[],
            "partenaire"=>$partenaire,
            "date_signature"=>$date_signature,
            "etape_accord"=>$etape_accord,
            "information_additionnelle"=>$information_additionnelle,
            "derniere_ligne"=>count(session()->get("list_partenaires_accord")??[])-1
        ]);
    }


    /**
     * Supprimer une ligne des partenaires
     */

    function deletePartenaireAccord(Request $request){

        $id_partenaire = $request->id_partenaire;
        $id_ligne = $request->id_ligne;

        $list_partenaires_accord = session()->get("list_partenaires_accord");
        $list_partenaires_accord_ids = session()->get("list_partenaires_accord_ids");
        $list_partenaires_accord_objet = session()->get("list_partenaires_accord_objet");

        $list_partenaires_accord_new = [];
        $list_partenaires_accord_ids_new = [];
        $list_partenaires_accord_objet_new = [];


        for($i=0; $i< count(session()->get("list_partenaires_accord")); ++$i){

                if($i != $id_ligne){

                        $list_partenaires_accord_new[] = $list_partenaires_accord[$i];
                        $list_partenaires_accord_ids_new[] = $list_partenaires_accord_ids[$i];
                        $list_partenaires_accord_objet_new[] = $list_partenaires_accord_objet[$i];
                    }
                }

                session()->put("list_partenaires_accord",$list_partenaires_accord_new);
                session()->put("list_partenaires_accord_ids",$list_partenaires_accord_ids_new);
                session()->put("list_partenaires_accord_objet",$list_partenaires_accord_objet_new);


                /**
                 * Verification si ce partenaire est déjà utilisé dans les établissements cibles
                 */

                if(session()->has("list_etablissements_cibles_accord")){

                    $list_etablissements_cibles_accord = session()->get("list_etablissements_cibles_accord");
                    $list_etablissements_cibles_accord_ids = session()->get("list_etablissements_cibles_accord_ids");
                    $list_etablissements_accord_objet = session()->get("list_etablissements_accord_objet");

                    $list_etablissements_cibles_accord_new = [];
                    $list_etablissements_cibles_accord_ids_new = [];
                    $list_etablissements_accord_objet_new = [];

                    for($i=0; $i< count($list_etablissements_cibles_accord); $i++){


                            if($list_etablissements_cibles_accord[$i]["partenaire_id"] != $id_partenaire){

                                    $list_etablissements_cibles_accord_new[] = $list_etablissements_cibles_accord[$i];
                                    $list_etablissements_cibles_accord_ids_new[] = $list_etablissements_cibles_accord_ids[$i];
                                    $list_etablissements_accord_objet_new[] = $list_etablissements_accord_objet[$i];
                                }
                            }

                            session()->put("list_etablissements_cibles_accord",$list_etablissements_cibles_accord_new);
                            session()->put("list_etablissements_cibles_accord_ids",$list_etablissements_cibles_accord_ids_new);
                            session()->put("list_etablissements_accord_objet",$list_etablissements_accord_objet_new);


                }

        return response()->json([
            "id_ligne"=>$id_ligne
        ]);
    }



    /**
     * Enregistrer liste etablissements cibles accord
     */
    function saveListeEtablissementsCibleAccord(Request $request){

        $id_etablissement = $request->id_etablissement??0;
        $appellation = $request->appellation;
        $partenaire_id = $request->partenaire_id;


        $partenaire = Partenaire::find($partenaire_id);

        if($id_etablissement == 0 && empty($appellation)){

            $appellation = "Tous les établissements";
        }

        // $etablissement = new StructureAffilieePartenaire();
        // $etablissement->partenaireAffilie()->associate($partenaire);

        $etablissement = new Partenaire();
        $etablissement->partenaireAffilie()->associate($partenaire);

        if(session()->has("list_etablissements_cibles_accord")){

            if(!in_array($id_etablissement."_".$partenaire_id,session()->get("list_etablissements_cibles_accord_ids"))){

                $list_etablissements_cibles_accord = session()->get("list_etablissements_cibles_accord");

                $list_etablissements_cibles_accord[]=["id"=>$id_etablissement,"appellation"=>$appellation,"partenaire_id"=>$partenaire_id];

                session()->put("list_etablissements_cibles_accord",$list_etablissements_cibles_accord);
                session()->push("list_etablissements_cibles_accord_ids",$id_etablissement."_".$partenaire_id);


                if($id_etablissement != 0){

                    $etablissement = Partenaire::with("partenaireAffilie")->find($id_etablissement);
                    // $etablissement = StructureAffilieePartenaire::with("partenaireAffilie")->find($id_etablissement);
                }
                $etablissement->appellation=$appellation;

                session()->push("list_etablissements_accord_objet",$etablissement);

            }
            else
            {
                $message="Cet établissement est déjà pris...";
            }


        }
        else{

            session()->put("list_etablissements_cibles_accord",[["id"=>$id_etablissement,"appellation"=>$appellation,"partenaire_id"=>$partenaire_id]]);
            session()->put("list_etablissements_cibles_accord_ids",[$id_etablissement."_".$partenaire_id]);

            if($id_etablissement != 0){

                $etablissement = Partenaire::with("partenaireAffilie")->find($id_etablissement);
                // $etablissement = StructureAffilieePartenaire::with("partenaireAffilie")->find($id_etablissement);
            }

            $etablissement->appellation=$appellation;


            session()->put("list_etablissements_accord_objet",[$etablissement]);

        }



        return response()->json([

            "message"=>$message ??"ok",
            "list_etablissements_cibles_accord"=>session()->get("list_etablissements_cibles_accord"),
            "list_etablissements_cibles_accord_ids"=>session()->get("list_etablissements_cibles_accord_ids"),
            "etablissement"=>$etablissement,
            "appellation"=>$appellation,
            "derniere_ligne"=>count(session()->get("list_etablissements_cibles_accord"))-1
        ]);
    }



     /**
     * Supprimer une ligne des etablissements cibles
     */

    function deleteEtablissementCibleAccord(Request $request){

        $id_ligne = $request->id_ligne;

        $list_etablissements_cibles_accord = session()->get("list_etablissements_cibles_accord");
        $list_etablissements_cibles_accord_ids = session()->get("list_etablissements_cibles_accord_ids");
        $list_etablissements_accord_objet = session()->get("list_etablissements_accord_objet");

        $list_etablissements_cibles_accord_new = [];
        $list_etablissements_cibles_accord_ids_new = [];
        $list_etablissements_accord_objet_new = [];


        for($i=0; $i< count(session()->get("list_etablissements_cibles_accord")??[]); ++$i){

                if($i != $id_ligne){

                        $list_etablissements_cibles_accord_new[] = $list_etablissements_cibles_accord[$i];
                        $list_etablissements_cibles_accord_ids_new[] = $list_etablissements_cibles_accord_ids[$i];
                        $list_etablissements_accord_objet_new[] = $list_etablissements_accord_objet[$i];
                    }
        }

                session()->put("list_etablissements_cibles_accord",$list_etablissements_cibles_accord_new);
                session()->put("list_etablissements_cibles_accord_ids",$list_etablissements_cibles_accord_ids_new);
                session()->put("list_etablissements_accord_objet",$list_etablissements_accord_objet_new);

        return response()->json([
            "id_ligne"=>$id_ligne
        ]);
    }



    /**
     * Selection Etape Accord a partir de son Id
     */

    function getEtapeAccordById(Request $request){

        $id_etape = $request->id_etape;

        $etape_accord = EtapeAccord::find($id_etape);

        return response()->json(
            compact("etape_accord")
        );
    }


    /**
     * Affichage sans rechargement de page de la liste des partenaires
     *
     */

    function getListPartenairesAccordsUL(Request $request){

        $html_ul = "";

        if(session()->has("list_partenaires_accord_objet")){

            $html_ul = "<ul class='row ma-liste '>";
            $compteur=0;


            $list_partenaires_accord_objet = session()->get("list_partenaires_accord_objet");

            foreach ($list_partenaires_accord_objet as $key => $partenaire) {

                $html_ul.="<li class='col-12'>".
                "<a href='".route("partenaire.show",$partenaire->id)."'>".
                $partenaire->nom_structure." ( Signé le ".date("d/m/Y",strtotime($partenaire->date_signature))." ), ".$partenaire->etape_accord->intitule." ( ".$partenaire->information_additionnelle.")".
                "</a>".
            "</li>";

            }
            $html_ul .= "</ul>";
        }

        return response()->json(
            compact("html_ul")
        );
    }



    /**
     * Affichage sans rechargement de page de la liste des établissements cibles
     *
     */

    function getListEtablissementsCiblesAccordsUL(Request $request){

        $html_ul = "";

        if(session()->has("list_etablissements_accord_objet")){

            $html_ul = "<ul class='row ma-liste '>";
            $compteur=0;


            $list_etablissements_accord_objet = session()->get("list_etablissements_accord_objet");

            foreach ($list_etablissements_accord_objet as $key => $etablissement) {

                $appellation = $etablissement->nom_structure ?? $etablissement->appellation;

                $intitule_partenaire = "Tous les partenaires";

                if($etablissement->partenaireAffilie != null){

                    $intitule_partenaire = $etablissement->partenaireAffilie->nom_structure;
                }

                $html_ul.=" <li class='col-12'>".
                "<a href='#'>".
                    $appellation." (".$intitule_partenaire.")".
                "</a>".
            "</li>";

            }
            $html_ul .= "</ul>";
        }

        return response()->json(
            compact("html_ul")
        );
    }

    /**
     * Get liste des partenaires à l'accord sélectionnés, y compris le partenaire béninois
     */

    function getListePartenairesAccordsOptionsPourEtablissementsCiblesModal(){


        $html_options = "<option value=''>Tous les partenaires</option>";

        if(session()->has("list_partenaires_accord_objet")){


            $list_partenaires_accord_objet = session()->get("list_partenaires_accord_objet");
            // $html_options = "<optgroup></optgroup>";

            foreach ($list_partenaires_accord_objet as $key => $partenaire) {

                $html_options.="<option value='".$partenaire->id."'>".$partenaire->nom_structure."</option>";

            }
        }

        //Insertion du partenaire beninois

        if(session()->has("partenaire_beninois")){

            $partenaire_beninois_id = session()->get("partenaire_beninois");

            $partenaire_beninois_objet = Partenaire::find($partenaire_beninois_id);

            if($partenaire_beninois_objet){

                $html_options.="<option value='".$partenaire_beninois_objet->id."'>".$partenaire_beninois_objet->nom_structure."</option>";

            }
        }

        return response()->json(
            compact("html_options")
        );
    }



    /**
     * Get liste des partenaires à l'accord sélectionnés, sans le partenaire béninois
     */

    function getListePartenairesAccordsOptionsPartenairesModal(Request $request){

        $accord_cooperation_id = $request->accord_cooperation_id;


        $html_options="";
        $list_partenaires = [];


        if($accord_cooperation_id == null){


            if(session()->has("partenaire_beninois")){

                $partenaire_beninois_id = session()->get("partenaire_beninois");

                $list_partenaires = Partenaire::where("id","<>",$partenaire_beninois_id)->get();

            }
            else
            {
                $list_partenaires = Partenaire::all();

            }
        }
        else
        {

            $accord = AccordCooperation::find($accord_cooperation_id);

            if($accord){

                $partenaire_beninois = $accord->partenaire_beninois()->get()[0];
                $list_partenaires_accord = $accord->partenaires()->get();

                $list_ids_partenaires_a_exclure=[];


                foreach ($list_partenaires_accord   as $key => $partenaire) {

                    $list_ids_partenaires_a_exclure[] = $partenaire->id;
                }

                $list_ids_partenaires_a_exclure[] = $partenaire_beninois->id;

                session()->put("partenaire_beninois",$partenaire_beninois->id);
                $list_partenaires = Partenaire::whereNotIn("id",$list_ids_partenaires_a_exclure)->get();


            }
        }



                foreach ($list_partenaires as $key => $partenaire) {

                    $html_options.="<option value='".$partenaire->id."'>".$partenaire->nom_structure."</option>";

                }

        return response()->json(
            compact("html_options")
        );
    }


    /**
     * Liste des établissements
     */

    function getListEtablissementOptions(Request $request){

        $list_etablissements = null ;

        if(session()->has("list_partenaires_accord_ids")){

            $list_ids_partenaires = session()->get("list_partenaires_accord_ids");

            $list_etablissements = Partenaire::whereIn("partenaire_parent",$list_ids_partenaires)->get();
            // $list_etablissements = StructureAffilieePartenaire::whereIn("partenaire_id",$list_ids_partenaires)->get();

        }
        else
        {
            $list_etablissements = Partenaire::whereNotNull("partenaire_parent")->get();
            // $list_etablissements = StructureAffilieePartenaire::all();
        }

        $html_options = "<option value=''>Tous les établissements</option>";

        foreach ($list_etablissements as $key => $etabl) {

            $html_options.="<option value='".$etabl->id."'>".$etabl->nom_structure."</option>";

        }

        return response()->json([
            "html_options"=>$html_options,
            "message"=>"ok"
        ]);
    }

    /**
     * Mise en session du partenaire beninois choisi
     */

    function mettreEnSessionPartenaireBeninois(Request $request){

        $partenaire_beninois = $request->partenaire_beninois;

        session()->put("partenaire_beninois",$partenaire_beninois);

        $partenaire = Partenaire::find($partenaire_beninois);

        $etablissement_partenaire_beninois = $partenaire->listStructuresAffiliees()->get();


        session()->put("etablissement_partenaire_beninois",$etablissement_partenaire_beninois);

        return response()->json(
            [
                "message"=>"ok",
                "etablissement_partenaire_beninois"=>$etablissement_partenaire_beninois,
                "partenaire_beninois"=>$partenaire_beninois
            ]
            );
    }

     /**
     * Mise en session du partenaire bénéficiaire choisi
     */

     function mettreEnSessionPartenaireBeneficiaire(Request $request){

        $partenaire_beneficiaire = $request->partenaire_beneficiaire;

        session()->put("partenaire_beneficiaire",$partenaire_beneficiaire);

        $partenaire = Partenaire::find($partenaire_beneficiaire);

        $etablissement_partenaire_beneficiaire = $partenaire->listStructuresAffiliees()->get();


        session()->put("etablissement_partenaire_beneficiaire_choisi",$etablissement_partenaire_beneficiaire);

        return response()->json(
            [
                "message"=>"ok",
                "etablissement_partenaire_beneficiaire"=>$etablissement_partenaire_beneficiaire,
                "partenaire_beneficiaire"=>$partenaire_beneficiaire
            ]
            );
    }


    /**
     * Supprimer un accord de coopération
     */


    function supprimerAccordCooperation(Request $request){

        $id_accord = $request->id_accord;

        AccordCooperation::destroy($id_accord);

        //on supprime d'abord tous les tuples concernant cet accord dans la table pivot
        DB::table('accord_cooperation_partenaire_relationships')
        ->where("accord_cooperation_id", $id_accord)->delete();

        DB::table('pivot_accord_etapes')
        ->where("accord_id", $id_accord)->delete();

         //supprime tous les tuples concernant les établissements cibles de l'accord
        DB::table('etabl_cibles_accords')
        ->where("accord_cooperation_id", $id_accord)->delete();

        DB::table('pivot_accord_nature_accords')
        ->where("accord_cooperation_id", $id_accord)->delete();


        return response()->json([
            "message"=>"ok"
        ]);


    }


    /**
     * Mettre en session objectif spécifique
     */

    function mettreEnSessionObjectifSpecifique(Request $request){

        

        $intitule_objectif = $request->intitule_objectif;

        if(session()->has("list_objectifs_specifiques")){


            if(in_array($intitule_objectif, session()->get("list_objectifs_specifiques"))){

                $message="Cet objectif est déjà renseigné...";
                $code_erreur =1;
            }
            else{

                session()->push("list_objectifs_specifiques",$intitule_objectif);
            }

        }
        else
        {
            session()->put("list_objectifs_specifiques",[$intitule_objectif]);

        }


        return response()->json([
            "message"=>$message?? "Objectif bien ajouté",
            "code_erreur"=>$code_erreur??0,
            "numero_ligne"=> count(session()->get("list_objectifs_specifiques"))-1
        ]);
    }


    /**
     * UL
    */
    function getListObjectifsSpecifiquesUL(Request $request){

        $html_ul = "";

        if(session()->has("list_objectifs_specifiques")){

            $html_ul = "<ul class='ma-liste '>";
            $compteur=0;


            $list_objectifs_sepcifiques = session()->get("list_objectifs_specifiques");

            foreach ($list_objectifs_sepcifiques as $key => $obj) {

                $html_ul.="<li class='col-12'>".
                "<a href='#'>".
                $obj.
                "</a>".
            "</li>";

            }
            $html_ul .= "</ul>";
        }

        return response()->json(
            compact("html_ul")
        );
    }


    /**
     *
     */

    function  deleteObjectifSpecifique(Request $request){

        $id_ligne = $request->id_ligne;

        $list_objectifs_specifiques = session()->get("list_objectifs_specifiques");

        $list_objectifs_specifiques_new = [];

        for($i=0; $i < count($list_objectifs_specifiques); ++$i){


            if($i != $id_ligne){

                $list_objectifs_specifiques_new[] = $list_objectifs_specifiques[$i];
            }
        }

        session()->put("list_objectifs_specifiques",$list_objectifs_specifiques_new);

        return response()->json([
            "message"=>"Supprimé",
            "ligne"=>$id_ligne
        ]);

    }



    /**
     * Mettre en session résultat attendu
     */

    function mettreEnSessionResultatAttendu(Request $request){

        $intitule_resultat = $request->intitule_resultat;

        if(session()->has("list_resultats_attendus")){


            if(in_array($intitule_resultat, session()->get("list_resultats_attendus"))){

                $message="Ce résultat est déjà renseigné...";
                $code_erreur =1;
            }
            else{

                session()->push("list_resultats_attendus",$intitule_resultat);
            }

        }
        else
        {
            session()->put("list_resultats_attendus",[$intitule_resultat]);

        }


        return response()->json([
            "message"=>$message?? "Résultat bien ajouté",
            "code_erreur"=>$code_erreur??0,
            "numero_ligne"=> count(session()->get("list_resultats_attendus"))-1
        ]);
    }


    /**
     * UL
    */
    function getListResultatsAttendusUL(Request $request){

        $html_ul = "";

        if(session()->has("list_resultats_attendus")){

            $html_ul = "<ul class='ma-liste '>";
            $compteur=0;


            $list_resultats_attendus = session()->get("list_resultats_attendus");

            foreach ($list_resultats_attendus as $key => $res) {

                $html_ul.="<li class='col-12'>".
                "<a href='#'>".
                $res.
                "</a>".
            "</li>";

            }
            $html_ul .= "</ul>";
        }

        return response()->json(
            compact("html_ul")
        );
    }


    /**
     *
     */

    function  deleteResultatAttendu(Request $request){

        $id_ligne = $request->id_ligne;

        $list_resultats_attendus = session()->get("list_resultats_attendus");

        $list_resultats_attendus_new = [];

        for($i=0; $i < count($list_resultats_attendus); ++$i){


            if($i != $id_ligne){

                $list_resultats_attendus_new[] = $list_resultats_attendus[$i];
            }
        }

        session()->put("list_resultats_attendus",$list_resultats_attendus_new);

        return response()->json([
            "message"=>"Supprimé",
            "ligne"=>$id_ligne
        ]);

    }





    /**
     * Supprimer un projet
     */

    function supprimerProjet(Request $request){

        $id_projet = $request->id_projet;



        //on supprime d'abord tous les tuples concernant ce projet
        DB::table('zones_intervention_projets')
        ->where("projet_id", $id_projet)->delete();

        DB::table('objectif_specifiques')
        ->where("projet_id", $id_projet)->delete();

        RepartitionCoutProjet::where("projet_id",$id_projet)->delete();


        Projet::destroy($id_projet);

        return response()->json([
            "message"=>"Suppression effectuée..."
        ]);


    }


    /**
     * Change du projet sur Action; on sélectionne les objectifs spécifiques plus les actions qui vont avec
     */

    function getListObjectifsSpecifiquesProjet(Request $request){

        $id_projet = $request->id_projet;

        session()->put("id_projet",$id_projet);

        $list_objectifs_specifiques_actions = ObjectifSpecifique::with(["listeActionsObjectifSpecifique"])
        ->where("projet_id",$id_projet)
        ->get()
        ->map(function($objectif){

            $objectif->objectif_view_link = route("objectif-specifique.show",$objectif->id);
            return $objectif;
        });


        session()->put("list_objectifs_specifiques_actions",$list_objectifs_specifiques_actions);


        return response()->json([

            "list_objectifs_specifiques_actions"=>$list_objectifs_specifiques_actions
        ]);
    }


    /**
     * GESTION DES ACTIONS DES OBJECTIFS SPECIFIQUES
     */


    /**
     * Mettre en session une action d'un objectif spécifique
     */

    function mettreEnSessionAction(Request $request){

        $intitule_action = $request->intitule_action;

        if(session()->has("list_actions_objectifs_specifiques")){


            if(in_array($intitule_action, session()->get("list_actions_objectifs_specifiques"))){

                $message="Cette action est déjà renseignée...";
                $code_erreur =1;
            }
            else{

                session()->push("list_actions_objectifs_specifiques",$intitule_action);
            }

        }
        else
        {
            session()->put("list_actions_objectifs_specifiques",[$intitule_action]);

        }


        return response()->json([
            "message"=>$message?? "action bien ajoutée",
            "code_erreur"=>$code_erreur??0,
            "numero_ligne"=> count(session()->get("list_actions_objectifs_specifiques"))-1
        ]);
    }


    /**
     * UL
    */
    function getListActionsUL(Request $request){

        $html_ul = "";

        if(session()->has("list_actions_objectifs_specifiques")){

            $html_ul = "<ul class='ma-liste '>";
            $compteur=0;


            $$list_actions = session()->get("list_actions_objectifs_specifiques");

            foreach ($list_actions as $key => $action) {

                $html_ul.="<li class='col-12'>".
                "<a href='#'>".
                $action.
                "</a>".
            "</li>";

            }
            $html_ul .= "</ul>";
        }

        return response()->json(
            compact("html_ul")
        );
    }


    /**
     *
     */

    function  deleteAction(Request $request){

        $id_ligne = $request->id_ligne;

        $list_actions = session()->get("list_actions_objectifs_specifiques");

        $list_actions_new = [];

        for($i=0; $i < count($list_actions); ++$i){


            if($i != $id_ligne){

                $list_actions_new[] = $list_actions[$i];
            }
        }

        session()->put("list_actions_objectifs_specifiques",$list_actions_new);

        return response()->json([
            "message"=>"Supprimé",
            "ligne"=>$id_ligne
        ]);

    }

    /**
     * Verifier si les actions en session n'ont pas encore été enregistrées ou pas
     */

    function verifierSiActionsEnregistrees(){

        return session()->has("list_actions_objectifs_specifiques");
    }


    /**
     * Enregistrer les actions d'un objectif spécifique
     */

    function enregistrerActionsObjectifSpecifique(Request $request){

        $objectif_specifique_id = $request->objectif_specifique_id;

        if(session()->has("list_actions_objectifs_specifiques")){


            foreach (session()->get("list_actions_objectifs_specifiques") as $key => $action) {

                $action_obj = new ActionProjet();

                $action_obj->intitule = $action;
                $action_obj->objectif_specifique_id = $objectif_specifique_id;
                $action_obj->save();

            }

            session()->forget("list_actions_objectifs_specifiques") ;
        }
        else
        {
            $message="Aucune action n'est encore ajoutée...";
            $code_erreur = 1;
        }

        return response()->json([
            "message"=>$message??"Les actions ont été bien enregistrées...",
            "code_erreur"=>$code_erreur??0
        ]);


    }

    /**
     * Effacer la variable de session des actions
     */

    function effacerSessionActions(){

        session()->forget("list_actions_objectifs_specifiques");

        return 1;
    }

    /**
     * Supprimer action
     */

    function supprimerActionFromBaseDeDonnees(Request $request){

        $id_action = $request->id_action;

        $action_a_supprimer = ActionProjet::find($id_action);

        if($action_a_supprimer){

            DB::table('activite_relatives_actions')
            ->where("actions_obj_specifique_id", $id_action)
            ->delete();

            ActionProjet::destroy($id_action);

            $id_projet = session()->get("id_projet");

            $list_objectifs_specifiques_actions = ObjectifSpecifique::with("listeActionsObjectifSpecifique")
            ->where("projet_id",$id_projet)
            ->get();

            session()->put("list_objectifs_specifiques_actions",$list_objectifs_specifiques_actions);

        }
        else
        {
            $message="L'action que vous voulez supprimer n'existe pas...";
            $code_erreur=1;
        }

        return response()->json([

            "message"=>$message??"Suppression effectuée...",
            "code_erreur"=>$code_erreur??0
        ]);
    }


    /**
     * Supprimer objectif spécifique
     */

    function supprimerObjectifSpecifiqueFromBaseDeDonnees(Request $request){

        $objectif_specifique_id = $request->objectif_specifique_id;

        $objectif_specifique_a_supprimer = ObjectifSpecifique::find($objectif_specifique_id);

        if($objectif_specifique_a_supprimer){

            DB::table('actions_obj_specifiques')->where("objectif_specifique_id",$objectif_specifique_id)->delete();


            ObjectifSpecifique::destroy($objectif_specifique_id);

            $id_projet = session()->get("id_projet");

            $list_objectifs_specifiques_actions = ObjectifSpecifique::with("listeActionsObjectifSpecifique")
            ->where("projet_id",$id_projet)
            ->get();

            session()->put("list_objectifs_specifiques_actions",$list_objectifs_specifiques_actions);

        }
        else
        {
            $message="L'objectif spécifique que vous voulez supprimer n'existe pas...";
            $code_erreur=1;
        }

        return response()->json([

            "message"=>$message??"Suppression effectuée...",
            "code_erreur"=>$code_erreur??0
        ]);
    }


    /**
     * Mettre en session un objectif spécifique à enregistrer directement dans la base de données depuis la boite de dialogue
     */

    function mettreEnSessionObjectifsSpecifiquesBDD(Request $request){

        $intitule_objectif= $request->intitule_objectif;

        if(session()->has("list_objectifs_specifiques_bdd")){


            if(in_array($intitule_objectif, session()->get("list_objectifs_specifiques_bdd"))){

                $message="Cet objectif est déjà renseigné...";
                $code_erreur =1;
            }
            else{

                session()->push("list_objectifs_specifiques_bdd",$intitule_objectif);
            }

        }
        else
        {
            session()->put("list_objectifs_specifiques_bdd",[$intitule_objectif]);

        }


        return response()->json([
            "message"=>$message?? "Objectif bien ajouté",
            "code_erreur"=>$code_erreur??0,
            "numero_ligne"=> count(session()->get("list_objectifs_specifiques_bdd"))-1
        ]);
    }



    /**
     * Mettre en session un résultat attendu à enregistrer directement dans la base de données depuis la boite de dialogue
     */

    function mettreEnSessionResultatsAttendusBDD(Request $request){

        $intitule_resultat= $request->intitule_resultat;

        if(session()->has("list_resultats_attendus_bdd")){


            if(in_array($intitule_resultat, session()->get("list_resultats_attendus_bdd"))){

                $message="Ce résultat est déjà renseigné...";
                $code_erreur =1;
            }
            else{

                session()->push("list_resultats_attendus_bdd",$intitule_resultat);
            }

        }
        else
        {
            session()->put("list_resultats_attendus_bdd",[$intitule_resultat]);

        }


        return response()->json([
            "message"=>$message?? "Résultat bien ajouté",
            "code_erreur"=>$code_erreur??0,
            "numero_ligne"=> count(session()->get("list_resultats_attendus_bdd"))-1
        ]);
    }


     /**
     * Effacer la variable de session des objectifs spécifiques
     */

    function effacerSessionObjectifsSpecifiques(){

        session()->forget("list_objectifs_specifiques_bdd");

        return 1;
    }
     /**
     * Effacer la variable de session des résultats
     */

    function effacerSessionResultatsAttendus(){

        session()->forget("list_resultats_attendus_bdd");

        return 1;
    }

     /**
     * Verifier si les résultats attendus en session n'ont pas encore été enregistrés ou pas
     */

    function verifierSiResultatsAttendusEnregistres(){

        return session()->has("list_resultats_attendus_bdd");
    }
     /**
     * Verifier si les objectifs spécifiques en session n'ont pas encore été enregistrés ou pas
     */

    function verifierSiObjectifsSpecifiquesEnregistres(){

        return session()->has("list_objectifs_specifiques_bdd");
    }


    /**
     *
     */

    function  deleteObjectifSpecifiqueDialog(Request $request){

        $id_ligne = $request->id_ligne;

        $list_objectifs_specifiques_bdd = session()->get("list_objectifs_specifiques_bdd");

        $list_objectifs_specifiques_bdd_new = [];

        for($i=0; $i < count($list_objectifs_specifiques_bdd); ++$i){


            if($i != $id_ligne){

                $list_objectifs_specifiques_bdd_new[] = $list_objectifs_specifiques_bdd[$i];
            }
        }

        session()->put("list_objectifs_specifiques_bdd",$list_objectifs_specifiques_bdd_new);

        return response()->json([
            "message"=>"Supprimé",
            "ligne"=>$id_ligne
        ]);

    }


    /**
     *
     */

    function  deleteResultatAttenduDialog(Request $request){

        $id_ligne = $request->id_ligne;

        $list_resultats_attendus_bdd = session()->get("list_resultats_attendus_bdd");

        $list_resultats_attendus_bdd_new = [];

        for($i=0; $i < count($list_resultats_attendus_bdd); ++$i){


            if($i != $id_ligne){

                $list_resultats_attendus_bdd_new[] = $list_resultats_attendus_bdd[$i];
            }
        }

        session()->put("list_resultats_attendus_bdd",$list_resultats_attendus_bdd);

        return response()->json([
            "message"=>"Supprimé",
            "ligne"=>$id_ligne
        ]);

    }



    /**
     * Enregistrer les objectifs spécifiques d'un projet
     */

    function enregistrerObjectifsSpecifiquesProjet(Request $request){

        $projet_id = $request->projet_id;

        if(session()->has("list_objectifs_specifiques_bdd")){


            foreach (session()->get("list_objectifs_specifiques_bdd") as $key => $obj) {

                $objectif_specifique = new ObjectifSpecifique();

                $objectif_specifique->intitule = $obj;
                $objectif_specifique->projet_id = $projet_id;
                $objectif_specifique->save();

            }

            session()->forget("list_objectifs_specifiques_bdd") ;
        }
        else
        {
            $message="Aucun objectif spécifique n'est encore ajouté...";
            $code_erreur = 1;
        }

        return response()->json([
            "message"=>$message??"Les objectifs spécifiques ont été bien enregistrés...",
            "code_erreur"=>$code_erreur??0
        ]);


    }
    /**
     * Enregistrer les résultats attendus d'un projet
     */

    function enregistrerResultatsAttendusProjet(Request $request){

        $projet_id = $request->projet_id;

        if(session()->has("list_resultats_attendus_bdd")){


            foreach (session()->get("list_resultats_attendus_bdd") as $key => $resultat) {

                $resultat_attendu = new ResultatAttendu();

                $resultat_attendu->intitule = $resultat;
                $resultat_attendu->projet_id = $projet_id;
                $resultat_attendu->save();

            }

            session()->forget("list_resultats_attendus_bdd") ;
        }
        else
        {
            $message="Aucun résultat attendu n'est encore ajouté...";
            $code_erreur = 1;
        }

        return response()->json([
            "message"=>$message??"Les résultats attendus ont été bien enregistrés...",
            "code_erreur"=>$code_erreur??0
        ]);


    }


    /**
     * Modifier l'intitulé d'un objectif
     */

    function editerIntituleObjectif(Request $request){

        $objectif_specifique_id_edit = $request->objectif_specifique_id_edit;
        $objectif_specifique_intitule_edit = $request->objectif_specifique_intitule_edit;

        $objectif_specifique_a_modifier = ObjectifSpecifique::find($objectif_specifique_id_edit);

        if($objectif_specifique_a_modifier){

            $objectif_specifique_a_modifier->intitule = $objectif_specifique_intitule_edit;

            $objectif_specifique_a_modifier->save();
        }
        else
        {
            $message="L'objectif que vous voulez modifier n'existe pas...";
            $code_erreur=1;
        }


        return response()->json([
            "message"=>$message??"Modification bien effectuée...",
            "code_erreur"=>$code_erreur??0
        ]);
    }



    /**
     * Modifier l'intitulé d'une action
     */

    function editerIntituleAction(Request $request){

        $action_id_edit = $request->action_id_edit;
        $action_intitule_edit = $request->action_intitule_edit;

        $action_a_modifier = ActionProjet::find($action_id_edit);

        if($action_a_modifier){

            $action_a_modifier->intitule = $action_intitule_edit;

            $action_a_modifier->save();
        }
        else
        {
            $message="L'action que vous voulez modifier n'existe pas...";
            $code_erreur=1;
        }


        return response()->json([
            "message"=>$message??"Modification bien effectuée...",
            "code_erreur"=>$code_erreur??0
        ]);
    }


    /**
     * Cette méthode permettra de prendre le total des accords de coopérations et des accords cadres
     * afin d'afficher sur le lineChart
     */

    function getInfosTotalAccordsLineChartAccueil(Request $request){


        $connection = config('database.default');

        $driver = config("database.connections.{$connection}.driver");

        $list_accord_cooperation_par_annee = [];


        if($driver =="pgsql"){

            $list_accord_cooperation_par_annee = DB::table('accord_cooperations')
            ->select(DB::raw("date_part('year', date_signature) as annee"), DB::raw("count(*) as total"))
            ->groupBy("annee")
            ->get();

        }
        else
        {
            $list_accord_cooperation_par_annee = DB::table('accord_cooperations')
            ->select(DB::raw("Year(date_signature) as annee"), DB::raw("count(*) as total"))
            ->groupBy("annee")
            ->get();
        }


        $list_annees = [];
        $list_total_accords = [];


        foreach ($list_accord_cooperation_par_annee as $key => $record) {

            $list_annees[] = $record->annee;
            $list_total_accords[] = $record->total;

        }

        return response()->json(
            compact("list_annees","list_total_accords")
        );

    }


    public function getListPartenairesAccord(Request $request){

        $accord_cooperation_id = $request->accord_cooperation_id;

        $accord = AccordCooperation::find($accord_cooperation_id);


        $list_partenaires = [];

        if($accord){

            $list_partenaires [] = Partenaire::find($accord->partenaire_beninois_id);

            if(!empty($accord->partenaires())){

                foreach($accord->partenaires()->get() as $key=>$partenaire){
    
                    $list_partenaires [] = Partenaire::find($partenaire->id);
                    
                }
            }
        }


        session()->put("partenaires_accord_projet",$list_partenaires);//je mets cela en session

        return response()->json([
            "partenaires"=>$list_partenaires,
            "message"=>"ok"
        ]);
    }



}
