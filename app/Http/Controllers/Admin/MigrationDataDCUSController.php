<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\AccordCooperation;
use App\Models\AccordCooperationPartenaireRelationship;
use App\Models\EtablissementCibleAccordCooperation;
use App\Models\EtapeAccord;
use App\Models\NatureAccord;
use App\Models\Partenaire;
use Illuminate\Http\Request;
use App\Models\Pays;
use App\Models\PivotAccordEtape;
use App\Models\PivotAccordNatureAccord;
use App\Models\StructureAffilieePartenaire;
use Database\Seeders\AccordCooperationPartenaireRelationshipSeeder;

class MigrationDataDCUSController extends Controller
{
    //

    function __construct()
    {
        $this->middleware("auth");
    }

    function insererPays(){

        set_time_limit( 0 );

        $file_pays_name = public_path()."\\assets\\csv\\Pays.csv";

        $file = fopen($file_pays_name, "r");

        $compteur = 0;
        while (($getData = fgetcsv($file, 10000, ",")) !== FALSE)
        {
            if($compteur++ > 0){



                $tab_data = explode(";",$getData[0]);

                //verifier si  ce pays est déjà enregistré
                $pays_ancien = Pays::where("nom_pays",$tab_data[0])->first();

                if($pays_ancien == null){

                    $pays = Pays::create([
                        "nom_pays"=>$tab_data[0],
                        "continent"=>$tab_data[1],
                    ]);
                }


           echo "<strong> Pays $compteur inséré </strong>";
            }
        }

        return "c'est bon";


    }


    /**
     *
     */

    function insererPartenaire(){

        set_time_limit( 0 );

        $tab_tables = [
            "Part_a_new.csv",
            // "Part_b.csv",
            // "Part_c.csv",
            // "Part_d.csv",
            // "Part_e.csv",
            // "Part_f.csv",
            // "Part_g.csv",
            // "Part_h.csv",
            // "Part_i.csv",
            // "Part_j.csv",
        ];


        foreach ($tab_tables as $key => $fichier_csv) {


            $file_pays_name = public_path()."\\assets\\csv\\$fichier_csv";

            $file = fopen($file_pays_name, "r");

            $compteur = 0;
            while (($getData = fgetcsv($file, 10000, ",")) !== FALSE)
            {

                if($compteur++ > 0){

                    $tab_data = explode(";",$getData[0]);


                    if($tab_data[1] != "Aucun(e)"){

                        if(count($tab_data) < 6){

                            dd($tab_data);
                           }


                           try {

                            $nom_partenaire = $tab_data[5];
                        $pays_partenaire = $tab_data[3];
                        $statut_partenaire = $tab_data[4];

                        $sigle_structure_affiliee = $tab_data[1];
                        $nom_structure_affiliee = $tab_data[2];

                        $partenaire = Partenaire::where("intitule",$nom_partenaire)->first();
                        $pays = Pays::where("nom_pays",$pays_partenaire)->first();


                        if($partenaire == null){

                            $partenaire = Partenaire::create([
                                "intitule"=>$nom_partenaire,
                                "sigle"=>$nom_partenaire,
                                "pays_id"=>$pays->id,
                                "statut"=>$statut_partenaire
                            ]);
                        }

                        //enregistrement etablissement cible

                        $structure_affiliee = StructureAffilieePartenaire::where("nom_structure",$nom_structure_affiliee)->first();

                        if($structure_affiliee == null){

                            $structure_affiliee = StructureAffilieePartenaire::create([
                                "nom_structure"=>$nom_structure_affiliee,
                                "sigle"=>$sigle_structure_affiliee,
                                "partenaire_id"=>$partenaire->id,

                            ]);
                        }

                           } catch (\Throwable $th) {

                            dd($tab_data, $th->getMessage(), $th->getLine());
                           }

                    }


                echo "<strong> Pays $compteur inséré </strong>";
                }
            }
        }


        return "c'est bon";


    }



    /**
     *
     */

    function insererPartenaireVersion3(){

        set_time_limit( 0 );

        $file_partenaire_name = public_path()."\\assets\\csv\\univ_benin_acc.csv";

            $file = fopen($file_partenaire_name, "r");

            $compteur = 0;
            while (($getData = fgetcsv($file, 10000, ",")) !== FALSE)
            {

                if($compteur++ > 0){

                    $tab_data = explode(";",$getData[0]);


                    if($tab_data[1] != "Aucun(e)"){


                        try {

                            $sigle_partenaire = $tab_data[0];
                            $intitule_partenaire = $tab_data[1];
                        $pays_partenaire = $tab_data[2];
                        $statut_partenaire = $tab_data[3];


                        $partenaire = Partenaire::where("sigle",$sigle_partenaire)->first();
                        $pays = Pays::where("nom_pays",$pays_partenaire)->first();

                        if($pays == null){

                            $pays = Pays::create([
                                "nom_pays"=>$pays_partenaire,
                                "continent"=>"Afrique"
                            ]);
                        }


                        if($partenaire == null){

                            $partenaire = Partenaire::create([
                                "intitule"=>$intitule_partenaire,
                                "sigle"=>$sigle_partenaire,
                                "pays_id"=>$pays->id,
                                "statut"=>$statut_partenaire
                            ]);
                        }

                        } catch (\Throwable $th) {

                        dd($tab_data, $th->getMessage(), $th->getLine());
                        }

                    }


                echo "<strong> Partenaire version3  $compteur inséré </strong>";
            }
        }


        return "c'est bon";


    }


    /**
     * Inserer etablissement
     */
    function insererEtablissementCSV(){

        $file_pays_name = public_path()."\\assets\\csv\\copie_etablissement.csv";

            $file = fopen($file_pays_name, "r");

            $compteur = 0;
            while (($getData = fgetcsv($file, 10000, ",")) !== FALSE)
            {

                if($compteur++ > 0){

                    $tab_data = explode(";",$getData[0]);


                    if($tab_data[1] != "Aucun(e)"){


                           try {

                            $sigle_structure = $tab_data[1];
                            $nom_structure = $tab_data[2];
                        $pays_partenaire = "Bénin";
                        $nom_partenaire = $tab_data[3];



                        $partenaire = Partenaire::where("intitule",$nom_partenaire)->first();
                        $pays = Pays::where("nom_pays",$pays_partenaire)->first();


                        if($partenaire == null){

                            $partenaire = Partenaire::create([
                                "intitule"=>$nom_partenaire,
                                "sigle"=>$nom_partenaire,
                                "pays_id"=>$pays->id,
                            ]);
                        }

                        //enregistrement etablissement cible

                        $structure_affiliee = StructureAffilieePartenaire::where("nom_structure",$nom_structure)->first();

                        if($structure_affiliee == null){

                            $structure_affiliee = StructureAffilieePartenaire::create([
                                "nom_structure"=>$nom_structure,
                                "sigle"=>$sigle_structure,
                                "partenaire_id"=>$partenaire->id,

                            ]);
                        }

                           } catch (\Throwable $th) {

                            dd($tab_data, $th->getMessage(), $th->getLine());
                           }

                    }


                echo "<strong> Etablissement $compteur inséré </strong>";
                }
            }

            return "c'est bon ";

    }


    /**
     *Accord de coppération
     */
    function InsererAccordCooperationCSV(){

        $file_accord_name = public_path()."\\assets\\csv\\accords_cooperation.csv";

        $etape_en_cours = EtapeAccord::where("intitule","est en cours")->first();


            $file = fopen($file_accord_name, "r");

            $compteur = 0;
            while (($getData = fgetcsv($file, 10000, ",")) !== FALSE)
            {

                if($compteur++ > 0){

                    $tab_data = explode(";",$getData[0]);


                    if($tab_data[1] != "Aucun(e)"){


                           try {

                            $continent = $tab_data[13];

                            $part_a = $tab_data[1];
                            $partenaire_a = Partenaire::where("sigle", $part_a)->first();
                            $pays_a = Pays::where("nom_pays","Bénin")->first();

                            if($partenaire_a ==null){

                                $partenaire_a = Partenaire::create([
                                    "intitule"=>$part_a,
                                    "sigle"=>$part_a,
                                    "pays_id"=>$pays_a->id
                                ]);
                            }

                            $part_b = $tab_data[2];
                            $nom_pays_b = $tab_data[6];
                            $partenaire_b = Partenaire::where("sigle", $part_b)->first();
                            $pays_b = Pays::where("nom_pays",$nom_pays_b)->first();

                            if($pays_b == null){

                                $pays_b = Pays::create(
                                    [
                                        "nom_pays"=>$nom_pays_b,
                                        "continent"=>$continent
                                    ]
                                    );
                            }

                            if($partenaire_b ==null){

                                $partenaire_b = Partenaire::create([
                                    "intitule"=>$part_b,
                                    "sigle"=>$part_b,
                                    "pays_id"=>$pays_b->id
                                ]);
                            }

                            $part_c = $tab_data[3];
                            $partenaire_c = Partenaire::where("sigle", $part_c)->first();

                            if($partenaire_c ==null && $part_c != ""){

                                $partenaire_c= Partenaire::create([
                                    "intitule"=>$part_c,
                                    "sigle"=>$part_c,
                                    "pays_id"=>$pays_a->id
                                ]);
                            }

                            $part_e = $tab_data[4];
                            $partenaire_e = Partenaire::where("sigle", $part_e)->first();

                            if($partenaire_e ==null && $part_e != ""){

                                $partenaire_e= Partenaire::create([
                                    "intitule"=>$part_e,
                                    "sigle"=>$part_e,
                                    "pays_id"=>$pays_a->id
                                ]);
                            }

                            $part_d = $tab_data[5];
                            $partenaire_d = Partenaire::where("sigle", $part_d)->first();
                            if($partenaire_d ==null && $part_d != ""){

                                $partenaire_d= Partenaire::create([
                                    "intitule"=>$part_d,
                                    "sigle"=>$part_d,
                                    "pays_id"=>$pays_a->id
                                ]);
                            }




                            $date_signature = $tab_data[7];

                            $tab_date = explode("/", $date_signature);

                            $date_signature = $tab_date[2]."-".$tab_date[1]."-".$tab_date[0];

                            $precision_domaine_accord = $tab_data[8];

                            $intitule_accord_document = $tab_data[9]; //nature de l'accord


                            //on enregistre dans nature accord
                            $nature_accord = NatureAccord::where("intitule_nature",$intitule_accord_document)->first();
                            if($nature_accord == null){


                                $nature_accord = NatureAccord::create([
                                    "intitule_nature"=>$intitule_accord_document
                                    ]);
                            }



                            $etablissement_cible = $tab_data[10];

                            $etabl_cible = new EtablissementCibleAccordCooperation();

                            if($etablissement_cible != "Tous Ets"){

                                $etablissement = StructureAffilieePartenaire::where("sigle",$etablissement_cible)->first();

                                if($etablissement == null){

                                    $etablissement = StructureAffilieePartenaire::create([
                                        "nom_structure"=>$etablissement_cible,
                                        "sigle"=>$etablissement_cible,
                                        "partenaire_id"=>$partenaire_a->id,
                                    ]);
                                }
                                $etabl_cible->structure_affiliee_partenaire_id = $etablissement->id;
                                $etabl_cible->partenaire_id = $etablissement->partenaire_id;

                            }
                            else
                            {
                                $etabl_cible->structure_affiliee_partenaire_id = 0;
                                $etabl_cible->partenaire_id = 0;
                                $etabl_cible->appellation = $etablissement_cible;
                            }


                            $type_accord = strtolower($tab_data[11]);

                            $domaine_type = $tab_data[12];




                            $accord_existant = AccordCooperation::where("intitule",$intitule_accord_document)->first();

                        if($accord_existant == null){

                            $accord_existant = AccordCooperation::create([
                                "intitule"=>$precision_domaine_accord,
                                "partenaire_beninois_id"=>($partenaire_a != null)?$partenaire_a->id : 0,
                                "domaine"=>$domaine_type,
                                "precisions_sur_domaine"=>$precision_domaine_accord,
                                "type_accord"=>$type_accord,
                                "date_signature"=>$date_signature,

                            ]);

                            if($accord_existant != null){

                                $etabl_cible->accord_cooperation_id = $accord_existant->id;
                                $etabl_cible->save();


                                 //pivot nature accord

                                $pivot_nature_accord = new PivotAccordNatureAccord();
                                $pivot_nature_accord->accord_cooperation_id = $accord_existant->id;
                                $pivot_nature_accord->nature_accord_id = $nature_accord->id;
                                $pivot_nature_accord->save();

                                //enregistrement des partenaires
                                 //liste des partenaires sauf le partenaire béninois
                                $tab_partenaires = [
                                    $partenaire_b, $partenaire_c, $partenaire_d, $partenaire_e
                                ];

                                foreach ($tab_partenaires as $key => $partenaire) {

                                    if($partenaire != null){

                                        $partenaire_accord_relationship = new AccordCooperationPartenaireRelationship();

                                        $partenaire_accord_relationship->partenaire_id = $partenaire->id;
                                        $partenaire_accord_relationship->accord_cooperation_id = $accord_existant->id;
                                        $partenaire_accord_relationship->type_partenaire_accord = "Partenaire";
                                        $partenaire_accord_relationship->date_signature = $date_signature;

                                        $partenaire_accord_relationship->save();


                                        //enregistrement de l'étape de l'accord

                                        $pivot_etape_accord = new PivotAccordEtape();
                                        $pivot_etape_accord->accord_id = $accord_existant->id;
                                        $pivot_etape_accord->partenaire_id = $partenaire->id;
                                        $pivot_etape_accord->etape_accord_id = $etape_en_cours->id;
                                        $pivot_etape_accord->info = "oui";
                                        $pivot_etape_accord->date_etape_accord = $date_signature;
                                        $pivot_etape_accord->save();

                                    }
                                }
                            }

                        }


                           } catch (\Throwable $th) {

                            dd($tab_data, $th->getMessage(),
                            $th->getLine(),
                        $th->getFile());
                           }

                    }


                echo "<strong> Accord $compteur inséré </strong>";
                }
            }

            return "c'est bon ";

    }

}
