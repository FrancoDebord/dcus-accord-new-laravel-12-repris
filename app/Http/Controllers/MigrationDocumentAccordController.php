<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MigrationDocumentAccordController extends Controller
{
    //

    function migrerDocumentAccord(Request $request){

        $list_documents = [
            ["id_accord"=>1356,"date_signature"=>"1982-03-19","document"=>"Accord_Bayreuth.pdf","part_benin"=>"UNB","date_signature_partenaire"=>"1982-03-19","partenaire"=>"UDBA","observation"=>''],
            ["id_accord"=>1354,"date_signature"=>"1982-12-30","document"=>"ACLimoges_82.pdf","part_benin"=>"FSS","date_signature_partenaire"=>"1982-12-30","partenaire"=>"Uli2","observation"=>''],
            ["id_accord"=>1353,"date_signature"=>"1982-06-15","document"=>"ACDijon_82.pdf","part_benin"=>"UNB","date_signature_partenaire"=>"1982-06-15","partenaire"=>"UD","observation"=>''],
            ["id_accord"=>1357,"date_signature"=>"1984-01-25","document"=>"AC_Dijon_84.pdf","part_benin"=>"UNB","date_signature_partenaire"=>"1984-01-25","partenaire"=>"UD","observation"=>''],
            ["id_accord"=>1358,"date_signature"=>"1985-04-19","document"=>"AC_Laval_85.pdf","part_benin"=>"FSS","date_signature_partenaire"=>"1985-01-11","partenaire"=>"Ulav","observation"=>''],
            ["id_accord"=>1360,"date_signature"=>"1986-05-29","document"=>"ACMichigan.pdf","part_benin"=>"UNB","date_signature_partenaire"=>"1986-05-29","partenaire"=>"WSU","observation"=>''],
            ["id_accord"=>1359,"date_signature"=>"1986-06-17","document"=>"ACStrasbourg.pdf","part_benin"=>"UNB","date_signature_partenaire"=>"1986-03-18","partenaire"=>"ULPS","observation"=>''],
            ["id_accord"=>1213,"date_signature"=>"1987-03-04","document"=>"ACCNAM.pdf","part_benin"=>"INE","date_signature_partenaire"=>"1987-03-04","partenaire"=>"INTEC","observation"=>''],
            ["id_accord"=>1212,"date_signature"=>"1987-11-04","document"=>"ACLiège.pdf","part_benin"=>"UNB","date_signature_partenaire"=>"1987-11-04","partenaire"=>"UEL","observation"=>''],
            ["id_accord"=>1214,"date_signature"=>"1988-06-01","document"=>"ACLouisPasteur.pdf","part_benin"=>"UNB","date_signature_partenaire"=>"1988-05-03","partenaire"=>"ULPS","observation"=>''],
            ["id_accord"=>1215,"date_signature"=>"1989-03-03","document"=>"AC_Laval_89.pdf","part_benin"=>"UNB","date_signature_partenaire"=>"1989-11-20","partenaire"=>"Ulav","observation"=>''],
            ["id_accord"=>1216,"date_signature"=>"1991-11-18","document"=>"ACNice-Sophia.pdf","part_benin"=>"UNB","date_signature_partenaire"=>"1991-11-18","partenaire"=>"UNSA","observation"=>"Le Bénin a signé le 14-08-1991"],
            ["id_accord"=>1217,"date_signature"=>"1991-03-19","document"=>"Agr_IIASS.pdf","part_benin"=>"IMSP","date_signature_partenaire"=>"1991-03-19","partenaire"=>"IIAS","observation"=>''],
            ["id_accord"=>1218,"date_signature"=>"1992-02-07","document"=>"ACCnam.pdf","part_benin"=>"INE","date_signature_partenaire"=>"1992-01-10","partenaire"=>"CNAM","observation"=>''],
            ["id_accord"=>1219,"date_signature"=>"1992-11-11","document"=>"ACLille.pdf","part_benin"=>"UNB","date_signature_partenaire"=>"1992-09-11","partenaire"=>"ULi2","observation"=>''],
            ["id_accord"=>1221,"date_signature"=>"1992-12-21","document"=>"AC_Reims_93.pdf","part_benin"=>"UNB","date_signature_partenaire"=>"1993-03-26","partenaire"=>"URCA","observation"=>'Le Bénin a signé le 21-12-1992'],
            ["id_accord"=>1222,"date_signature"=>"1993-08-16","document"=>"ACBourgogne.pdf","part_benin"=>"UNB","date_signature_partenaire"=>"1993-08-16","partenaire"=>"UB","observation"=>''],
            ["id_accord"=>1223,"date_signature"=>"1993-07-08","document"=>"ACCnam2.pdf","part_benin"=>"UNB","date_signature_partenaire"=>"1993-07-08","partenaire"=>"CNAM","observation"=>''],

        ];
    }
}
