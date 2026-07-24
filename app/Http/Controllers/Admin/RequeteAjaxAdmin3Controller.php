<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\AccordCooperation;
use App\Models\AccordCooperationPartenaireRelationship;
use App\Models\Actualite;
use App\Models\Bourse;
use App\Models\EtablissementCibleAccordCooperation;
use App\Models\Partenaire;
use App\Models\PivotAccordEtape;
use App\Models\StructureAffilieePartenaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RequeteAjaxAdmin3Controller extends Controller
{
    //

    function getListPartenairesAccord(Request $request){

        $accord_cooperation_id = $request->accord_cooperation_id;

        $accord = AccordCooperation::find($accord_cooperation_id);


        $list_partenaires = [];
        $parts_partenaires = [];

        $partenaire_beninois = [];

        if($accord){

            $list_partenaires = $accord->partenaires()->get();

            foreach ($list_partenaires as $key => $partenaire) {
                
                $parts_partenaires [] =0; //leur part est initialisée à 0
            }

            $partenaire_beninois = $accord->partenaire_beninois()->get()[0];
        }

        session()->put("list_partenaires_accord_repartition_couts",$list_partenaires);
        session()->put("parts_partenaires",$parts_partenaires);

        session()->put("partenaire_beninois_accord",$partenaire_beninois);
        session()->put("part_partenaire_beninois",0);
        session()->put("part_besoin_en_financement",0);

        session()->put("accord_cooperation_id",$accord_cooperation_id);


        return response()->json([
            "partenaire_beninois_accord"=>$partenaire_beninois,
            "list_partenaires"=>$list_partenaires
        ]);
    }


    /**
     * Verifier si les partenaires d'accord en session n'ont pas encore été enregistrées ou pas
     */

    function verifierPartenairesAccordsEnregistres(){

        return session()->has("list_partenaires_accord_objet");
    }

    /**
     * Effacer la variable de session des partenaires d'accord 
     */

    function effacerSessionPartenairesAccords(){

        session()->forget("list_partenaires_accord");
        session()->forget("list_partenaires_accord_ids");
        session()->forget("list_partenaires_accord_objet");

        return 1;
    }


    /**
     * Verifier si les établissements cibles d'accord en session n'ont pas encore été enregistrées ou pas
     */

    function verifierEtablissementsEnregistres(){

        return session()->has("list_etablissements_accord_objet");
    }

    /**
     * Effacer la variable de session des partenaires d'accord 
     */

    function effacerSessionEtablissements(){

        session()->forget("list_etablissements_cibles_accord");
        session()->forget("list_etablissements_cibles_accord_ids");
        session()->forget("list_etablissements_accord_objet");

        return 1;
    }



    /**
     * Enregistrement des partenaires à l'accord
     */

    function savePartenairesAccord(Request $request){


        if(session()->has("list_partenaires_accord_objet")){

            $accord_cooperation_id = $request->accord_cooperation_id;

            $list_partenaires_new = session()->get("list_partenaires_accord_objet");


            foreach ($list_partenaires_new as $key => $partenaire) {
                

                //enregistrement du partenaire
                $accord_partenaire_relationship = new AccordCooperationPartenaireRelationship();

                $accord_partenaire_relationship->partenaire_id = $partenaire->id;
                $accord_partenaire_relationship->accord_cooperation_id = $accord_cooperation_id;
                $accord_partenaire_relationship->type_partenaire_accord = "partenaire";
                $accord_partenaire_relationship->date_signature = $partenaire->date_signature;
                $accord_partenaire_relationship->save();



                //enregistrement de l'étape de l'accord
                $etape_accord_partenaire = new PivotAccordEtape();

                $etape_accord_partenaire->accord_id = $accord_cooperation_id;
                $etape_accord_partenaire->partenaire_id = $partenaire->id;
                $etape_accord_partenaire->etape_accord_id = $partenaire->etape_accord->id;
                $etape_accord_partenaire->info = $partenaire->information_additionnelle;
                $etape_accord_partenaire->date_etape_accord = $partenaire->date_signature;
                $etape_accord_partenaire->active = "oui";
                $etape_accord_partenaire->save();




            }

            $message="Les nouveaux partenaires ont été bien enregistrés...";

        
        }
        else
        {
            $message = "Vous n'avez encore choisi aucun partenaire...";
            $code_erreur=1;
        }

        $this->effacerSessionPartenairesAccords();

        return response()->json([
            "message"=>$message??"Nouveaux partenaires bien enregistrés...",
            "code_erreur"=>$code_erreur??0
        ]);


    }


    /**
     * Supprimer un partenaire d'un accord
     */

    function deletePartenaireFromAccordCooperation(Request $request){

        $accord_cooperation_id = $request->accord_cooperation_id;
        $partenaire_id = $request->partenaire_id;



        DB::table('accord_cooperation_partenaire_relationships')
        ->where("accord_cooperation_id",$accord_cooperation_id)
        ->where("partenaire_id",$partenaire_id)
        ->delete();


        DB::table('pivot_accord_etapes')
        ->where("accord_id",$accord_cooperation_id)
        ->where("partenaire_id",$partenaire_id)
        ->delete();


        DB::table('etabl_cibles_accords')
        ->where("accord_cooperation_id",$accord_cooperation_id)
        ->where("partenaire_id",$partenaire_id)
        ->delete();

        

        return response()->json([
            "message"=>"Partenaire supprimé avec succès",
            "code_erreur"=>0
        ]);

    }


     /**
     * Get liste des partenaires à l'accord sélectionnés, y compris le partenaire béninois
     */

    function getListePartenairesAccordsOptionsPourEtablissementsCiblesModalAddBDD(Request $request){


        $accord_cooperation_id = $request->accord_cooperation_id;

        $accord = AccordCooperation::find($accord_cooperation_id);


        $html_options = "<option value=''>Tous les partenaires</option>";


        if($accord){


            $list_partenaires_accord_objet = $accord->partenaires()->get();
            // $html_options = "<optgroup></optgroup>";

            foreach ($list_partenaires_accord_objet as $key => $partenaire) {

                $html_options.="<option value='".$partenaire->id."'>".$partenaire->nom_structure."</option>";

            }
        

        //Insertion du partenaire beninois


            $partenaire_beninois_id = $accord->partenaire_beninois()->get()[0]->id;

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
     * Liste des établissements
     */

    function getListEtablissementOptionsBDD(Request $request){



        $accord_cooperation_id = $request->accord_cooperation_id;
        $accord = AccordCooperation::find($accord_cooperation_id);

        $list_etablissements = null ;

        if($accord){

            $list_partenaires = $accord->partenaires()->get();

            foreach ($list_partenaires as $key => $partenaire) {
                
                $list_ids_partenaires[] = $partenaire->id;
            }


            $partenaire_beninois_id = $accord->partenaire_beninois()->get()[0]->id;

            $list_ids_partenaires [] = $partenaire_beninois_id;

            //sélection des établissements déjà pris pour cibles et donc à exclure de cette requête

            $etablissement_cible_accord_cooperation = $accord->etablissement_cible_accord_cooperation()->get();

            $list_etabl_ids_a_exclure = [];

            foreach ($etablissement_cible_accord_cooperation as $key => $etabl_exclu) {

            $list_etabl_ids_a_exclure [] = $etabl_exclu->id;
            
            }

            $list_etablissements = Partenaire::
            whereIn("partenaire_parent",$list_ids_partenaires)
            ->whereNotIn("id",$list_etabl_ids_a_exclure)
            ->get();
            // $list_etablissements = StructureAffilieePartenaire::
            // whereIn("partenaire_id",$list_ids_partenaires)
            // ->whereNotIn("id",$list_etabl_ids_a_exclure)
            // ->get();

        }
        else
        {
            // $list_etablissements = StructureAffilieePartenaire::all();
            $list_etablissements = Partenaire::whereNotNull("partenaire_parent")->get();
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
 * Enregistrer dans la base de données les établissements cibles sélectionnés
 */
    function saveEtablissementsCiblesBDD(Request $request){

        $accord_cooperation_id = $request->accord_cooperation_id;

        if(session()->has("list_etablissements_accord_objet")){


            $list_etablissements_cibles = session()->get("list_etablissements_accord_objet");

            foreach ($list_etablissements_cibles as $key => $etabl) {

                $etabl_cible = new EtablissementCibleAccordCooperation();

                $etabl_cible->appellation = $etabl->appellation;
                $etabl_cible->partenaire_id = $etabl->partenaire_id??0;
                $etabl_cible->structure_affiliee_partenaire_id = $etabl->id??0;
                $etabl_cible->accord_cooperation_id = $accord_cooperation_id;

                $etabl_cible->save();

            }

            $message="Les établissements cibles ont été bien enregistrés...";
            $code_erreur = 0;

        }
        else{

            $message="Veuillez sélectionner au moins un établissement cible...";
            $code_erreur=1;
        }

        $this->effacerSessionEtablissements();


        return response()->json([
            "message"=>$message??"",
            "code_erreur"=>$code_erreur??0
        ]);

    }


    /**
     * Supprimer un établissement cible
     */

    function deleteEtablissementCibleFromAccordCooperation(Request $request){

        $accord_cooperation_id = $request->accord_cooperation_id;
        $partenaire_id = $request->partenaire_id;
        $etablissement_cible_id = $request->etablissement_cible_id;


        // dd($accord_cooperation_id, $partenaire_id, $etablissement_cible_id);
        
        $c=DB::table('etabl_cibles_accords')
        ->where("accord_cooperation_id",$accord_cooperation_id)
        ->where("partenaire_id",$partenaire_id)
        ->where("structure_affiliee_partenaire_id",$etablissement_cible_id)
        ->delete();


        

        return response()->json([
            "message"=>"Etablissement cible supprimé avec succès",
            "code_erreur"=>0
        ]);

    }
   
   
    /**
     * Supprimer une news
     */

    function deleteNews(Request $request){

        $id_news = $request->id_news;

        Actualite::destroy($id_news);

        return response()->json([
            "message"=>"News supprimée avec succès",
            "code_erreur"=>0
        ]);

    }

    /**
     * Supprimer une bourse
     */

    function deleteBourse(Request $request){

        $id_bourse = $request->id_bourse;


        Bourse::destroy($id_bourse);

        return response()->json([
            "message"=>"Bourse supprimée avec succès",
            "code_erreur"=>0
        ]);

    }

}
