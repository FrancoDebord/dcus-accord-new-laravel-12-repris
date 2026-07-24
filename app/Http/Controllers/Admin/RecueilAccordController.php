<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\AccordCadre;
use App\Models\AccordCooperation;
use App\Services\PDFGenerator;
use Illuminate\Http\Request;

class RecueilAccordController extends Controller
{
    //

    function __construct()
    {
        
    }


    function recueilAccord(){

        $list_accords_cadres = AccordCadre::all();

        $list_accords_cooperation = AccordCooperation::all();


        return view("admin.recueil-accord.vue-recueil-accords", compact("list_accords_cadres","list_accords_cooperation"));

    }


    function imprimerRecueilAccordCadre(Request $request){

        $list_accords_cadres = AccordCadre::all();

        $headers = ["Intitulé de l'accord cadre","Pays ou Institution","Date de signature","URL de téléchargement"];

        $accords_cadres = [];

        foreach ($list_accords_cadres as $key => $accord_cadre) {
            
            $accords_cadres [] = [
                    $accord_cadre->intitule_accord_cadre,
                    $accord_cadre->identifiant_partie,
                    $accord_cadre->date_signature,
                    $accord_cadre->url_download_accord
            ];
        }


        $contraintes_largeurs = [0.4,0.05,0.15,0.4];

        $fpdf= new PDFGenerator();

        $fpdf->AliasNbPages();

        $fpdf->AddPage("L");
        // // $fpdf->SetFont('Courier', 'B', 18);
        $fpdf->setTitreFont();
        $fpdf->Cell(0, 12, iconv('UTF-8', '' ,"Liste des accords cadres signés"),1,"C",false);
        
        $fpdf->Ln(10);

        $fpdf->FancyTable($headers,$accords_cadres,$contraintes_largeurs);

        $fpdf->Output("I");
    }

}
