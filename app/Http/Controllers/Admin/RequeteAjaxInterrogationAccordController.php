<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\AccordCadre;
use App\Models\AccordCooperation;
use App\Models\Partenaire;
use App\Models\Pays;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RequeteAjaxInterrogationAccordController extends Controller
{
    //

    public static $colors = ["#3e95cd", "#8e5ea2","#3cba9f","#e8c3b9","#c45850"];

    function mettreEnSessionTypeAccordChoisi(Request $request){


        $type_accord = $request->type_accord;

        session()->put("type_accord_interrogation", $type_accord);

        return 1;
    }



    function getElementsCriteriaForPartenaireAndRegion(Request $request){

        $element_choisi = $request->element_choisi;

        $html_options="<option value=''>Sélectionner</option>";

        if($element_choisi =="partenaire"){

            
            $type_accord_interrogation = session()->get("type_accord_interrogation")??null;



            $list_partenaires = Pays::with([
                "listPartenaires"
            ])->get();

          

            foreach ($list_partenaires as $key => $pays) {
                    
                if(count($pays->listPartenaires??[]) >0){


                    $html_options.="<optgroup label='".$pays->nom_pays."'>";

                    foreach ($pays->listPartenaires as $key => $partenaire) {
                        

                        $html_options.="<option value='".$partenaire->id."'>".$partenaire->nom_structure."</option>";
                    }

                    $html_options.="</optgroup>";
                } 
            }


            
            // if($type_accord_interrogation){

                
            //     if($type_accord_interrogation =="accord_cadre"){

            //         //on doit spécifier une condition sur les relations pour que ce soit des partenaires multi-latéraux
            //         $list_partenaires = Partenaire::where("categorie_partenaire","multi-latéral")->get();
    
            //         foreach ($list_partenaires as $key => $partenaire) {
            //                     $html_options.="<option value='".$partenaire->id."'>".$partenaire->intitule."</option>";
            //             } 
                    
    
            //     }
            //     else{
    
            //         $list_partenaires = Pays::with([
            //             "listPartenaires"
            //         ])->get();
    
                  

            //         foreach ($list_partenaires as $key => $pays) {
                            
            //             if(count($pays->listPartenaires??[]) >0){
    
    
            //                 $html_options.="<optgroup label='".$pays->nom_pays."'>";
    
            //                 foreach ($pays->listPartenaires as $key => $partenaire) {
                                
    
            //                     $html_options.="<option value='".$partenaire->id."'>".$partenaire->intitule."</option>";
            //                 }
    
            //                 $html_options.="</optgroup>";
            //             } 
            //         }
    
            //     }
            // }
    

        }
        elseif($element_choisi == "pays"){

            $list_pays = Pays::all();

            foreach ($list_pays as $key => $pays) {
                                

                $html_options.="<option value='".$pays->id."'>".$pays->nom_pays."</option>";
            }
        }
        else{

            $all_regions = [
                "Afrique","Europe","Asie","Amerique","Australie","Océanie"
            ];

            foreach ($all_regions as $key => $region) {
                                

                $html_options.="<option value='".$region."'>".$region."</option>";
            }
        }

        return response()->json([
            "html_options"=>$html_options
        ]);
    }



    /**
     * Informations de statistiques
     */

    function getInformationsStatistiquesBar(Request $request){


        //statistiques générales
        //par nature

        // $list_donnees_statistiques_nature_accord = AccordCooperation::groupBy("nature_accord")
        // ->select("nature_accord",DB::raw("count(*) as total"))
        // ->union(
        //     AccordCadre::select(DB::raw(" 'Accord cadre' as nature_accord"),DB::raw("count(*) as total"))
        // )
        // ->get();

        $list_donnees_statistiques_nature_accord = AccordCooperation::groupBy("nature_accord")
        ->select("nature_accord",DB::raw("count(*) as total"))
       ->get();

        //detail des infos
        $tab_labels_natures_accord = [];
        $tab_nombre_accord_nature=[];


        foreach ($list_donnees_statistiques_nature_accord as $key => $infos) {

            $tab_labels_natures_accord[] = $infos["nature_accord"]??"Accord de coopération";
            $tab_nombre_accord_nature[] = $infos["total"]??0;
        }


        //stat par pays

        $list_donnees_statistiques_pays_accord = AccordCooperation::
        join("accord_cooperation_partenaire_relationships","accord_cooperations.id", "=","accord_cooperation_partenaire_relationships.accord_cooperation_id")
        ->join("partenaires","accord_cooperation_partenaire_relationships.partenaire_id","=","partenaires.id")
        ->join("pays","partenaires.pays_id","=","pays.id")
        ->groupBy("nom_pays")
        ->select("nom_pays",DB::raw("count(*) as total"))
        ->get();

        //detail des infos
        $tab_labels_pays_accord = [];
        $tab_nombre_accord_pays=[];


        foreach ($list_donnees_statistiques_pays_accord as $key => $infos) {

            $tab_labels_pays_accord[] = $infos["nom_pays"]??"Pays inconnu";
            $tab_nombre_accord_pays[] = $infos["total"]??0;
        }


        //par domaine

        $list_donnees_statistiques_domaine_accord = AccordCooperation::groupBy("domaine")
        ->select("domaine",DB::raw("count(*) as total"))
        ->get();

        //detail des infos
        $tab_labels_domaine_accord = [];
        $tab_nombre_accord_domaine=[];


        foreach ($list_donnees_statistiques_domaine_accord as $key => $infos) {

            $tab_labels_domaine_accord[] = $infos["domaine"]??"Domaine inconnu";
            $tab_nombre_accord_domaine[] = $infos["total"]??0;
        }



        //par date, mois, année

        $list_donnees_statistiques_annee_accord = AccordCooperation::groupBy("year")
        ->select("date_premiere_signature_accord as year",DB::raw("count(*) as total"))
        ->get();

        //detail des infos
        $tab_labels_annee_accord = [];
        $tab_nombre_accord_annee=[];


        foreach ($list_donnees_statistiques_annee_accord as $key => $infos) {

            $tab_labels_annee_accord[] = $infos["year"]??"année inconnue";
            $tab_nombre_accord_annee[] = $infos["total"]??0;
        }




        return response()->json(
            compact("tab_labels_natures_accord", "tab_nombre_accord_nature",
            "tab_labels_pays_accord","tab_nombre_accord_pays",
            "tab_labels_domaine_accord", "tab_nombre_accord_domaine",
            "tab_labels_annee_accord", "tab_nombre_accord_annee" )
        );

    }




    function getInformationsStatistiquesPie(Request $request){


        //statistiques générales
        //par nature

        // $list_donnees_statistiques_nature_accord = AccordCooperation::groupBy("nature_accord")
        // ->select("nature_accord",DB::raw("count(*) as total"))
        // ->union(
        //     AccordCadre::select(DB::raw(" 'Accord cadre' as nature_accord"),DB::raw("count(*) as total"))
        // )
        // ->get();

        $list_donnees_statistiques_nature_accord = AccordCooperation::groupBy("nature_accord")
        ->select("nature_accord",DB::raw("count(*) as total"))
       ->get();

        //detail des infos
        $tab_labels_natures_accord = [];
        $tab_nombre_accord_nature=[];


        foreach ($list_donnees_statistiques_nature_accord as $key => $infos) {

            
            $tab_labels_natures_accord[] = $infos["nature_accord"]??"Accord de coopération";
            $tab_nombre_accord_nature[] = $infos["total"]??0;
        }


        //stat par pays

        $list_donnees_statistiques_pays_accord = AccordCooperation::
        join("accord_cooperation_partenaire_relationships","accord_cooperations.id", "=","accord_cooperation_partenaire_relationships.accord_cooperation_id")
        ->join("partenaires","accord_cooperation_partenaire_relationships.partenaire_id","=","partenaires.id")
        ->join("pays","partenaires.pays_id","=","pays.id")
        ->groupBy("nom_pays")
        ->select("nom_pays",DB::raw("count(*) as total"))
        ->get();

        //detail des infos
        $tab_labels_pays_accord = [];
        $tab_nombre_accord_pays=[];


        foreach ($list_donnees_statistiques_pays_accord as $key => $infos) {

            $tab_labels_pays_accord[] = $infos["nom_pays"]??"Pays inconnu";
            $tab_nombre_accord_pays[] = $infos["total"]??0;
        }


        //par domaine

        $list_donnees_statistiques_domaine_accord = AccordCooperation::groupBy("domaine")
        ->select("domaine",DB::raw("count(*) as total"))
        ->get();

        //detail des infos
        $tab_labels_domaine_accord = [];
        $tab_nombre_accord_domaine=[];


        foreach ($list_donnees_statistiques_domaine_accord as $key => $infos) {

            $tab_labels_domaine_accord[] = $infos["domaine"]??"Domaine inconnu";
            $tab_nombre_accord_domaine[] = $infos["total"]??0;
        }



        //par date, mois, année

        $list_donnees_statistiques_annee_accord = AccordCooperation::groupBy("year")
        ->select("date_premiere_signature_accord as year",DB::raw("count(*) as total"))
        ->get();

        //detail des infos
        $tab_labels_annee_accord = [];
        $tab_nombre_accord_annee=[];


        foreach ($list_donnees_statistiques_annee_accord as $key => $infos) {

            $tab_labels_annee_accord[] = $infos["year"]??"année inconnue";
            $tab_nombre_accord_annee[] = $infos["total"]??0;
        }




        return response()->json(
            compact("tab_labels_natures_accord", "tab_nombre_accord_nature",
            "tab_labels_pays_accord","tab_nombre_accord_pays",
            "tab_labels_domaine_accord", "tab_nombre_accord_domaine",
            "tab_labels_annee_accord", "tab_nombre_accord_annee" )
        );

    }


    //line
    function getInformationsStatistiquesLine(Request $request){


        //statistiques générales
        //par nature

        // $list_donnees_statistiques_nature_accord = AccordCooperation::groupBy("nature_accord")
        // ->select("nature_accord",DB::raw("count(*) as total"))
        // ->union(
        //     AccordCadre::select(DB::raw(" 'Accord cadre' as nature_accord"),DB::raw("count(*) as total"))
        // )
        // ->get();

        $list_donnees_statistiques_nature_accord = AccordCooperation::groupBy("nature_accord")
        ->select("nature_accord",DB::raw("count(*) as total"))
        ->get();

        //detail des infos
        $tab_labels_natures_accord = [];
        $tab_nombre_accord_nature=[];


        foreach ($list_donnees_statistiques_nature_accord as $key => $infos) {

            
            $tab_labels_natures_accord[] = $infos["nature_accord"]??"Accord de coopération";
            $tab_nombre_accord_nature[] = $infos["total"]??0;
        }


        //stat par pays

        $list_donnees_statistiques_pays_accord = AccordCooperation::
        join("accord_cooperation_partenaire_relationships","accord_cooperations.id", "=","accord_cooperation_partenaire_relationships.accord_cooperation_id")
        ->join("partenaires","accord_cooperation_partenaire_relationships.partenaire_id","=","partenaires.id")
        ->join("pays","partenaires.pays_id","=","pays.id")
        ->groupBy("nom_pays")
        ->select("nom_pays",DB::raw("count(*) as total"))
        ->get();

        //detail des infos
        $tab_labels_pays_accord = [];
        $tab_nombre_accord_pays=[];


        foreach ($list_donnees_statistiques_pays_accord as $key => $infos) {

            $tab_labels_pays_accord[] = $infos["nom_pays"]??"Pays inconnu";
            $tab_nombre_accord_pays[] = $infos["total"]??0;
        }


        //par domaine

        $list_donnees_statistiques_domaine_accord = AccordCooperation::groupBy("domaine")
        ->select("domaine",DB::raw("count(*) as total"))
        ->get();

        //detail des infos
        $tab_labels_domaine_accord = [];
        $tab_nombre_accord_domaine=[];


        foreach ($list_donnees_statistiques_domaine_accord as $key => $infos) {

            $tab_labels_domaine_accord[] = $infos["domaine"]??"Domaine inconnu";
            $tab_nombre_accord_domaine[] = $infos["total"]??0;
        }



        //par date, mois, année

        $list_donnees_statistiques_annee_accord = AccordCooperation::groupBy("year")
        ->select("date_premiere_signature_accord as year",DB::raw("count(*) as total"))
        ->get();

        //detail des infos
        $tab_labels_annee_accord = [];
        $tab_nombre_accord_annee=[];


        foreach ($list_donnees_statistiques_annee_accord as $key => $infos) {

            $tab_labels_annee_accord[] = $infos["year"]??"année inconnue";
            $tab_nombre_accord_annee[] = $infos["total"]??0;
        }




        return response()->json(
            compact("tab_labels_natures_accord", "tab_nombre_accord_nature",
            "tab_labels_pays_accord","tab_nombre_accord_pays",
            "tab_labels_domaine_accord", "tab_nombre_accord_domaine",
            "tab_labels_annee_accord", "tab_nombre_accord_annee" )
        );

    }

}
