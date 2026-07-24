<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Arrondissement;
use App\Models\Commune;
use App\Models\Departement;
use App\Models\Pays;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class MigrationLocalitesBeninController extends Controller
{
    //

    function __construct()
    {
        $this->middleware("auth");
    }

    function insererCommune(){

        // dd(DB::connection()->getDatabaseName());
        set_time_limit( 0 );

        $file_pays_name = public_path()."\\assets\\csv\\communes_benin_departement.csv";

        $file = fopen($file_pays_name, "r");

        $compteur = 0;
        $compteur_commune = 1;
        while (($getData = fgetcsv($file, 10000, ",")) !== FALSE)
        {
            if($compteur++ > 0){



                $tab_data = explode(";",$getData[0]);

                // $tab_data[0] ==> Nom du déparetement

                //verifier si  ce departement est déjà enregistré
                $departement = Departement::where("nom_departement",$tab_data[0])->first();


                if($departement == null){

                    $departement = Departement::create([
                        "nom_departement"=>$tab_data[0],
                        // "id"=>$compteur-1
                        ]);
                }

                    if($departement){

                    for($i=1; $i<count($tab_data); ++$i){

                        $commune_check = Commune::where("nom_commune",$tab_data[$i])->first();

                        if(!$commune_check){

                            $commune_check = Commune::create([
                                "nom_commune"=>str_replace("\"","",$tab_data[$i]),
                                "departement_id"=>$departement->id,
                                "id"=>$compteur_commune++
                            ]);
                        }

                        echo "<strong> Commune $i insérée </strong>";
                    }
                }


        echo "<strong> Departement $compteur inséré </strong>";

        }
    }

        return "c'est bon";


    }


    /**
     *
     */
    function updatePaysWithCoordonneesGPS(){

        // dd(DB::connection()->getDatabaseName());
        set_time_limit( 0 );

        $file_pays_name = public_path()."\\assets\\csv\\countries_gps.csv";

        $file = fopen($file_pays_name, "r");

        $compteur = 0;
        $compteur_commune = 1;
        while (($getData = fgetcsv($file, 10000, ",")) !== FALSE)
        {
            if($compteur++ > 0){



                $tab_data = explode(";",$getData[0]);

                // $tab_data[0] ==> Nom du déparetement

                //verifier si  ce pays est déjà enregistré
                $pays = Pays::where("nom_pays",$tab_data[3])->first();


                if($pays == null){

                    $pays = Pays::create([
                        "nom_pays"=>$tab_data[3],
                        "latitude"=>$tab_data[1],
                        "longitude"=>$tab_data[2],
                        // "id"=>$compteur-1
                        ]);
                }
                else
                {
                    $pays->latitude = $tab_data [1];
                    $pays->longitude = $tab_data [2];
                    $pays->save();
                }



        echo "<strong> Pays $compteur inséré ou mis à jour </strong>";

        }
    }

        return "c'est bon";


    }



    function insererArrondissements(){

        // dd(DB::connection()->getDatabaseName());
        set_time_limit( 0 );

        $file_pays_name = public_path()."\\assets\\csv\\liste_arrondissements_communes.csv";

        $file = fopen($file_pays_name, "r");

        $compteur = 0;
        $compteur_arrondissement = 1;
        while (($getData = fgetcsv($file, 10000, ",")) !== FALSE)
        {
            if($compteur++ > 0){



                $tab_data = explode(";",$getData[0]);

                // $tab_data[0] ==> Nom de la commune

                //verifier si  cette commune  est déjà enregistrée
                $commune = Commune::where("nom_commune",$tab_data[0])->first();


                if($commune == null){

                    $commune = Commune::create([
                        "nom_commune"=>$tab_data[0],

                        ]);
                }

                    if($commune){


                        for($i=1; $i<count($tab_data); ++$i){

                            $arrondissement_check = Arrondissement::where("nom_arrondissement",$tab_data[$i])->first();

                        if(!$arrondissement_check){

                            $arrondissement_check = Arrondissement::create([
                                "nom_arrondissement"=>str_replace("\"","",$tab_data[$i]),
                                "commune_id"=>$commune->id,
                                "id"=>$compteur_arrondissement++
                            ]);
                        }

                        echo "<strong> arrondissement $i inséré </strong> <br/>";
                    }
                }


        echo "<strong> Commune $compteur insérée </strong>";

        }
    }

        return "c'est bon";


    }



    /**
     * Mettre à jour l'ancienne table Pays avec la nouvelle
     */

     function MettreAjourTablePays(Request $request){

        $nouvelle_table_pays = DB::table("pays_2")->select("*")->get();
        $compteur = 1;

        foreach ($nouvelle_table_pays as $key => $pays2) {
            
            $nom_pays = $pays2->nom_fr_fr;
            $code_iso = $pays2->code;
            $alpha2 = $pays2->alpha2;
            $alpha3 = $pays2->alpha3;


            $pays_a_mettre_ajour = Pays::where("nom_pays",$nom_pays)->first();


            
            if($pays_a_mettre_ajour){
                
                // $pays_update = Pays::find($pays_a_mettre_ajour->id);

                // dd($pays_update);
                $pays_a_mettre_ajour->code_iso = $code_iso;
                $pays_a_mettre_ajour->alpha2 = $alpha2;
                $pays_a_mettre_ajour->alpha3 = $alpha3;
                
                $update = $pays_a_mettre_ajour->save();
                
                var_dump($nom_pays, $pays_a_mettre_ajour->nom_pays, $compteur++,$update);
            }


        }

        return "Tout est bon";

     }

}
