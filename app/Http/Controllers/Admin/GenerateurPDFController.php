<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\AccordCooperation;
use App\Models\Arrondissement;
use App\Models\Commune;
use App\Models\Departement;
use App\Models\EtablissementCibleAccordCooperation;
use App\Models\EtapeAccord;
use App\Models\Partenaire;
use App\Models\Pays;
use Illuminate\Http\Request;
// use Cramby\Fpdf\Fpdf\Fpdf;
// use \Crabbly\Fpdf\Fpdf;
use App\Services\PDFGenerator;
use App\Models\PivotAccordEtape;
use App\Models\Projet;
use App\Models\RepartitionCoutProjet;
use App\Models\Village;
use App\Models\ZoneInterventionProjet;
use Illuminate\Support\Facades\DB;

class GenerateurPDFController extends Controller
{
    //

    function genererPDFTest(){


        $fpdf = new PDFGenerator();

        $fpdf->AddPage();
        $fpdf->SetFont('Courier', 'B', 18);
        $fpdf->Cell(50, 25, 'Hello World!');
        $fpdf->Output("I");
        // $fpdf->Output("I","kjkj.pdf",true);

    }


    /**
     * Générer de l'impression de l'accord de cooperation
     */
    function genererPDFAccord(Request $request){


        $id_accord = $request->id_accord;

        $accord_cooperation = AccordCooperation::with([
            "etablissement_cible_accord_cooperation",
            "nature_accord",
            "partenaires",
            "partenaire_beninois",
            "etapesAccords",
            "accord_cadre",
            "relationship_etablissement_partenaire_beninois",
            "listProjetsAccord"
        ])
        ->find($id_accord);


        $fpdf = new PDFGenerator();
        $fpdf->AliasNbPages();
        
        $fpdf->AddPage();
        // $fpdf->SetFont('Courier', 'B', 18);
        $fpdf->setTitreFont();
        // $fpdf->MultiCell(0, 12, htmlentities("Intitulé de l'accord : ".$accord_cooperation->intitule),1,"C",false);
        $fpdf->MultiCell(0, 12, iconv('UTF-8', '' ,"Intitulé de l'accord : ".$accord_cooperation->intitule),1,"C",false);
        
        $fpdf->Ln(10);

        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Résumé de l'accord" ),0,1);
        // $fpdf->Cell(0,0,iconv('UTF-8', '',"Résumé de l'accord" ),0,1);

        $fpdf->Ln(5);
        $fpdf->setNormalFont();
        $fpdf->MultiCell(0,8,iconv('UTF-8', '',$accord_cooperation->resume_accord??utf8_decode("Néant")  ),0,"J", false);
        

        $fpdf->Ln(10);

        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Description de l'accord" ),0,1);

        $fpdf->Ln(5);
        $fpdf->setNormalFont();
        $fpdf->MultiCell(0,8,iconv('UTF-8', '',$accord_cooperation->description_complete_accord??utf8_decode("Néant")  ),0,"J", false);
        
        $fpdf->Ln(10);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Nature de l'accord" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();
        $fpdf->cell(0,8,iconv('UTF-8', '',ucfirst($accord_cooperation->nature_accord)??utf8_decode("Néant")  ),0,"J", false);
        
        $fpdf->Ln(15);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Domaine(s) de coopération" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();
        $fpdf->cell(0,8,iconv('UTF-8', '',ucfirst($accord_cooperation->domaine)??utf8_decode("Néant")  ),0,"J", false);
        
        $fpdf->Ln(15);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Accord cadre de référence" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();
        $fpdf->cell(0,8,iconv('UTF-8', '',ucfirst($accord_cooperation->accord_cadre?$accord_cooperation->accord_cadre->intitule_accord_cadre:utf8_decode("Néant") ) ),0,"J", false);
        
        $identifiant_partie = $accord_cooperation->accord_cadre?$accord_cooperation->accord_cadre->identifiant_partie:null;
        $type_partie = $accord_cooperation->accord_cadre?$accord_cooperation->accord_cadre->type_partie:"pays";

        $infos_partie_accord_cadre = "";
        if($identifiant_partie != null){

            if($type_partie == "pays"){


                $pays = Pays::find($identifiant_partie);

                $infos_partie_accord_cadre = $pays->nom_pays;
            }
            else{

                $partenaire = Partenaire::with("pays")->find($identifiant_partie);

                $infos_partie_accord_cadre = $partenaire->intitule." (".$partenaire->pays->nom_pays.")";
            }
        }
        else
        {
            $infos_partie_accord_cadre = "Néant";
        }
        $fpdf->Ln(7);
        $fpdf->cell(0,8,iconv('UTF-8', '',"Signé avec : ".ucfirst($infos_partie_accord_cadre?? "Néant") ),0,"J", false);
        


        $fpdf->Ln(15);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Partenaire béninois" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();

        if($accord_cooperation->etablissement_partenaire_beninois != null){

            // $fpdf->cell(0,8,mb_convert_encoding( utf8_decode($accord_cooperation->partenaire_beninois->intitule."(".$accord_cooperation->relationship_etablissement_partenaire_beninois()->get()[0]->nom_structure).")", "utf-8"    ) ,0,"J", false);
            $fpdf->cell(0,8,iconv('UTF-8', 'UTF-8//IGNORE',$accord_cooperation->partenaire_beninois->intitule."(".$accord_cooperation->relationship_etablissement_partenaire_beninois()->get()[0]->nom_structure.")"    ) ,0,"J", false);
        }
        else
        {
            $fpdf->cell(0,8,iconv('UTF-8', 'UTF-8//TRANSLIT',$accord_cooperation->partenaire_beninois->intitule  ),0,"J", false);

        }
        


        $fpdf->Ln(15);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Les autres partenaires" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();

        $list_partenaires = $accord_cooperation->partenaires;

        foreach ($list_partenaires as $key => $partenaire) {


            $etape_accord = PivotAccordEtape::
            join("etape_accords","etape_accords.id","=", "pivot_accord_etapes.etape_accord_id")
            ->where("accord_id", $accord_cooperation->id)
            ->where("partenaire_id", $partenaire->id)
            ->where("active","oui")
            ->first();


            if($etape_accord != null){

                $fpdf->Cell(0,8,mb_convert_encoding("- ".$partenaire->intitule ." (".$etape_accord->intitule." le ".date("d/m/Y", strtotime($etape_accord->date_etape_accord)).") ",""  ),0,1, "L");
                // $fpdf->Cell(0,8,iconv('UTF-8', '',"- ".$partenaire->intitule ." (".$etape_accord->intitule." le ".date("d/m/Y", strtotime($etape_accord->date_signature)).") "  ),0,1, "L");
            }
            else
            {

                $fpdf->Cell(0,8,iconv('UTF-8', '',"- ".$partenaire->intitule),0,1, "L");
            }
        }
        


        $fpdf->Ln(15);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Les structures bénéficiaires" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();

        $list_etablissements_cibles = $accord_cooperation->etablissement_cible_accord_cooperation()->get();

        $list_etabl_cibles_extras = EtablissementCibleAccordCooperation::where("structure_affiliee_partenaire_id",0)
        // ->orWhere("structure_affiliee_partenaire_id",0)
        ->where("accord_cooperation_id",$accord_cooperation->id)
        ->get();


        foreach ($list_etablissements_cibles as $key => $etabl) {


            $fpdf->Cell(0,8,iconv('UTF-8', '',"- ".$etabl->nom_structure),0,1, "L");
        }


        foreach ($list_etabl_cibles_extras as $key => $etabl) {


            $partenaire ="Tous les partenaires";

            if(!empty($etabl->partenaire_id)){

                $p = Partenaire::find($etabl->partenaire_id);

                $partenaire = $p->intitule;
            }

            $fpdf->Cell(0,8,iconv('UTF-8', '',"- ".$etabl->appellation ) ,0,1, "L");
            
        }
        



        //les projets phares
        $fpdf->Ln(15);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Les principaux projets sur cet accord" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();

        $listProjetsAccord = $accord_cooperation->listProjetsAccord;

        foreach ($listProjetsAccord as $key => $projet) {


            $pourcentage_execution = DB::table('tache_activites')
            ->join("activite_relatives_actions", "activite_relatives_actions.id", "=", "tache_activites.activite_obj_spec_id")
            ->join("actions_obj_specifiques", "actions_obj_specifiques.id", "=", "activite_relatives_actions.actions_obj_specifique_id")
            ->join("objectif_specifiques", "objectif_specifiques.id", "=", "actions_obj_specifiques.objectif_specifique_id")
            ->join("projets", "projets.id", "=", "objectif_specifiques.projet_id")
            ->where("projet_id", $projet->id)
            ->avg("pourcentage_execution");


        $pourcentage_execution = round($pourcentage_execution, 2);

            $fpdf->Cell(0,8,iconv('UTF-8', '',"- ".$projet->intitule_projet."( Execute a ".$pourcentage_execution." %)"     ),0,1, "L");
        }
        

        $fpdf->Output("I");

    }


    /**
     * Générer le PDF projet
     */
    function genererPDFProjet(Request $request){


        $id_projet = $request->id_projet;

        $projet = Projet::with([
            "accordConcerne",
            "pilier",
            "axe",
            "secteurActiviteProjet",
            "organeTutelle",
            "arrimageOdd",
            "arrimagePnd",
            "objectifPlanStrategiqueStructure",
            "listeObjectifsSpecifiques",
            "listeResultatsAttendus",
            "zones_intervention"
        ])
        ->find($id_projet);


        $fpdf = new PDFGenerator();
        $fpdf->AliasNbPages();

        $fpdf->AddPage();
        // $fpdf->SetFont('Courier', 'B', 18);
        $fpdf->setTitreFont();
        $fpdf->MultiCell(0, 12, iconv('UTF-8', '' ,"Intitulé du projet : ".$projet->intitule_projet),1,"C",false);
        
        $fpdf->Ln(10);

        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Accord de coopération concerné par ce projet" ),0,1);

        $fpdf->Ln(5);
        $fpdf->setNormalFont();
        $fpdf->MultiCell(0,8,iconv('UTF-8', '',$projet->accordConcerne->intitule??utf8_decode("Néant")  ),0,"J", false);
        
        $fpdf->Ln(10);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Objectif global du projet" ),0,1);

        $fpdf->Ln(5);
        $fpdf->setNormalFont();
        $fpdf->MultiCell(0,8,iconv('UTF-8', '',$projet->objectif_global??utf8_decode("Néant")  ),0,"J", false);
        

        $fpdf->Ln(10);

        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Description du projet" ),0,1);

        $fpdf->Ln(5);
        $fpdf->setNormalFont();
        $fpdf->MultiCell(0,8,iconv('UTF-8', '',$projet->description_projet??utf8_decode("Néant")  ),0,"J", false);
        
        $fpdf->Ln(10);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Nature du projet" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();
        $fpdf->cell(0,8,iconv('UTF-8', '',ucfirst($projet->nature_projet)??utf8_decode("Néant")  ),0,"J", false);
        
        $fpdf->Ln(15);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Cout global du projet" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();
        $fpdf->cell(0,8,iconv('UTF-8', '',number_format((float)$projet->cout_global,0,"."," ") ." FCFA"??utf8_decode("Néant") ),0,"J", false);
        

        $repartition_couts = RepartitionCoutProjet::with([
            "partenaire"
        ])->where("projet_id",$projet->id)
        ->get();


        //les objectifs spécifiques
        $fpdf->Ln(15);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Répartition des couts sur ce projet" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();


        foreach ($repartition_couts as $key => $repart) {


            if($repart->partenaire != null){

                $fpdf->Cell(0,8,iconv('UTF-8', '',"- ".$repart->rubrique." : ".number_format((float)$repart->valeur,0,"."," ")." FCFA"     ). " (".$repart->partenaire->intitule.")" ,0,1, "L");
            }
            else{
                
                $fpdf->Cell(0,8,iconv('UTF-8', '',"- ".$repart->rubrique." : ".number_format((float)$repart->valeur,0,"."," ")." FCFA"     ). utf8_decode(" (Néant)") ,0,1, "L");
            }
        }



        $fpdf->Ln(15);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Pilier du PAG concerné par ce projet" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();
        $fpdf->cell(0,8,iconv('UTF-8', '',ucfirst($projet->pilier?$projet->pilier->intitule_pilier:utf8_decode("Néant") ) ),0,"J", false);
        
        $fpdf->Ln(15);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Axe du PAG concerné par ce projet" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();
        $fpdf->cell(0,8,iconv('UTF-8', '',ucfirst($projet->axe?$projet->axe->intitule_axe:utf8_decode("Néant") ) ),0,"J", false);
        
        $fpdf->Ln(15);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Organe de tutelle de ce projet" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();
        $fpdf->cell(0,8,iconv('UTF-8', '',ucfirst($projet->organeTutelle?$projet->organeTutelle->intitule_organe:utf8_decode("Néant") ) ),0,"J", false);
        
        $fpdf->Ln(15);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Arrimage ODD" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();
        $fpdf->cell(0,8,iconv('UTF-8', '',ucfirst($projet->arrimageODD?$projet->arrimageODD->intitule_objectif:utf8_decode("Néant") ) ),0,"J", false);
        
        $fpdf->Ln(15);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Arrimage PND" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();
        $fpdf->cell(0,8,iconv('UTF-8', '',ucfirst($projet->arrimagePND?$projet->arrimagePND->intitule_pnd:utf8_decode("Néant") ) ),0,"J", false);
        
        
        $fpdf->Ln(15);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Secteur d'activité concerné" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();
        $fpdf->cell(0,8,iconv('UTF-8', '',ucfirst($projet->secteurActiviteProjet?$projet->secteurActiviteProjet->intitule_secteur:utf8_decode("Néant") ) ),0,"J", false);
        
        $fpdf->Ln(15);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Objectif du plan stratégique de la structure" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();
        $fpdf->cell(0,8,iconv('UTF-8', '',ucfirst($projet->objectifPlanStrategiqueStructure?$projet->objectifPlanStrategiqueStructure->intitule:utf8_decode("Néant") ) ),0,"J", false);
        


        //les objectifs spécifiques
        $fpdf->Ln(15);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Les objectifs spécifiques de ce projet" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();

        $listeObjectifsSpecifiques = $projet->listeObjectifsSpecifiques;

        foreach ($listeObjectifsSpecifiques as $key => $obj) {


            $pourcentage_execution = DB::table('tache_activites')
            ->join("activite_relatives_actions","activite_relatives_actions.id","=","tache_activites.activite_obj_spec_id")
            ->join("actions_obj_specifiques","actions_obj_specifiques.id","=","activite_relatives_actions.actions_obj_specifique_id")
            ->join("objectif_specifiques","objectif_specifiques.id","=","actions_obj_specifiques.objectif_specifique_id")
            ->where("objectif_specifique_id",$obj->id)
            ->avg("pourcentage_execution");


        $pourcentage_execution = round($pourcentage_execution, 2);

            $fpdf->Cell(0,8,iconv('UTF-8', '',"- ".$obj->intitule." ( Executé a ".$pourcentage_execution." %)"     ),0,1, "L");
        }



        //les résultats attendus
        $fpdf->Ln(10);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Les résultats attendus de ce projet" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();

        $listeResultatsAttendus = $projet->listeResultatsAttendus;

        foreach ($listeResultatsAttendus as $key => $res) {

            $fpdf->Cell(0,8,iconv('UTF-8', '',"- ".$res->intitule),0,1, "L");
        }


        //gestion des zones d'intervention du projets
        // $list_zones_intervention_projet = $projet->zones_intervention;

        // $tab_region_zones = explode("@",$list_zones_intervention_projet);

        $list_zones_intervention_projet = ZoneInterventionProjet::where("projet_id",$projet->id)->get();

         //les zones d'intervention
        $fpdf->Ln(10);
        $fpdf->setTitre2Font();
        $fpdf->Cell(0,0,iconv('UTF-8', '',"Les zones d'intervention du projet" ),0,1);
        $fpdf->Ln(5);
        $fpdf->setNormalFont();

        foreach ($list_zones_intervention_projet as $key => $zone) {

            $nom_zone = [];

            if($zone->intitule_zone == "departements"){

                $data_zone = Departement::find($zone->zone_id);
                $nom_zone[] ="Département";
                $nom_zone[] =$data_zone->nom_departement;
            }
            elseif($zone->intitule_zone == "communes"){

                $data_zone = Commune::find($zone->zone_id);
                $nom_zone[] ="Commune";
                $nom_zone[] =$data_zone->nom_commune;
            }
            elseif($zone->intitule_zone == "arrondissements"){

                $data_zone = Arrondissement::find($zone->zone_id);
                $nom_zone[] ="Arrondissement";
                $nom_zone[] =$data_zone->nom_arrondissement;
            }
            else{

                $data_zone = Village::find($zone->zone_id);
                $nom_zone[] ="Village & Quartier de ville";
                $nom_zone[] =$data_zone->nom_village;
            }


            // $nom_zone = explode("#",$region);

            if(count($nom_zone) == 2){

                $fpdf->Cell(0,8,iconv('UTF-8', '',"- ".ucfirst($nom_zone[1])." : ".$nom_zone[0]),0,1, "L");
            }
        }


        $fpdf->Output("I");
    }



}
