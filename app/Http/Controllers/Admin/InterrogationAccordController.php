<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\AccordCadre;
use App\Models\AccordCooperation;
use App\Models\NatureAccord;
use App\Models\Partenaire;
use App\Models\Pays;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InterrogationAccordController extends Controller
{
    //

    function __construct()
    {
        $this->middleware("auth");
    }

    function index(){

        if (!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $list_partenaires_par_pays = Pays::with([
            "listPartenaires"
        ])->get();

        $list_partenaires_multi_lateral = Partenaire::where("categorie_partenaire","multi-latéral")->get();

        $list_pays = Pays::all();
        $all_regions = [
            "Afrique","Europe","Asie","Amerique","Australie","Océanie"
        ];

        $all_types_accord = NatureAccord::where("active","oui")->get();

        // $all_partenaires_beninois=Partenaire::join("pays","partenaires.pays_id","=","pays.id")
        // ->where('nom_pays',"Bénin")
        // ->select('nom_structure',"partenaires.id as id")->get();

        

        return view("admin.interrogation-accord.index-interrogation-accord",compact("list_partenaires_par_pays",'list_partenaires_multi_lateral',"list_pays","all_regions","all_types_accord"));
    }


    /**
     * Recherche des accords suivant des conditions
     */
    function rechercherAccordByCriteria(Request $request){

        if (!Auth::user()->isAuthorized("admin","create")){

            abort(403);
        }

        $list_resultats=[];
        $list_resultats_accord_cadre=[];

        $type_accord = $request->radio_type_accord;
            
        $list_resultats = $this->getAccordCooperation($request)
        ->select("accord_cooperations.*")
        ->get();

            
        session()->put("list_resultats",$list_resultats);
        session()->put("list_resultats_accord_cadre",$list_resultats_accord_cadre);

        return redirect()->route("interrogation-accord.index")->withInput();


    }


    // function getAccordCadre(Request $request){


    //     if (!Auth::user()->isAuthorized("admin","read")){

    //         abort(403);
    //     }


        
    //     $list_resultats = $list_resultats = AccordCadre::with(["partenaireAccordCadre"]);

    //     $date_debut = $request->date_debut;
    //     $date_fin = $request->date_fin;

    //     $radio_partenaire_ou_region = $request->radio_partenaire_ou_region;
    //     $partenaire_accord_cadre = $request->partenaire_accord_cadre;
    //     $partenaire_pays = $request->partenaire_pays;
    //     $partenaire_region = $request->partenaire_region;

    //     $where_clauses="";

    //     if($date_debut){

    //         if($date_fin){

    //             $where_clauses = "date_signature between '".$date_debut."' and '".$date_fin."'";
    //         }
    //         else{

    //             $where_clauses = "date_signature >= '".$date_debut."' ";
    //         }
    //     }
    //     elseif($date_fin){
            
    //         $where_clauses = " date_signature <= '".$date_fin."' ";

    //     }


    //     //Partenaires multi-latéraaux impliqués

    //     if($radio_partenaire_ou_region == "partenaire"){

    //         if(!empty($partenaire_accord_cadre)){
    
    //             if(!empty($where_clauses)){
    
    
    //                 $where_clauses .= " and identifiant_partie = ".$partenaire_accord_cadre." and type_partie='institution' ";
    //             }
    //             else{
                    
    //                 $where_clauses = " identifiant_partie = ".$partenaire_accord_cadre." and type_partie='institution' ";
    
    //             }
    
    //         }
    //     }
    //     elseif($radio_partenaire_ou_region == "pays"){

    //         //Pays  impliqués
    //         if(!empty($partenaire_pays)){
    
    //             if(!empty($where_clauses)){
    
    //                 $where_clauses .= " and identifiant_partie = ".$partenaire_pays." and type_partie='pays' ";
    //             }
    //             else{
                    
    //                 $where_clauses = " identifiant_partie = ".$partenaire_pays." and type_partie='pays' ";
    //             }
    //         }
    //     }
    //     else{

    //         //Régions  impliquées
    //         if(!empty($partenaire_region)){
    
    //             $list_resultats = $list_resultats->join("pays","pays.id","=","accord_cadres.identifiant_partie");
    
    //             if(!empty($where_clauses)){
    
    
    //                 $where_clauses .= "  and type_partie='pays' and pays.continent = '".$partenaire_region."'";
    //             }
    //             else{
    //                 $where_clauses = "  type_partie='pays' and pays.continent = '".$partenaire_region."'";
    
    //             }
    //         }
    //     }

        


    //     //Mettre les conditions
    //     if(!empty($where_clauses)){

    //         $list_resultats = $list_resultats->whereRaw($where_clauses);
          
    //     }

    //      $list_resultats = $list_resultats->groupBy("accord_cadres.id");
       
    //     return $list_resultats->select("accord_cadres.*");

    // }

    /**
     * 
     */

    function getAccordCooperation(Request $request){

        if (!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $type_accord = str_replace("'","\'",$request->radio_type_accord);
        $date_debut = $request->date_debut;
        $date_fin = $request->date_fin;

        
        $partenaire_beninois_initiateur = $request->partenaire_beninois_id;
        $etablissement_partenaire_beninois_initiateur = $request->etablissement_partenaire_beninois;
        
        $partenaire_beneficiaire = $request->partenaire_beneficiaire;
        $etablissement_partenaire_beneficiaire = $request->etablissement_partenaire_beneficiaire;


        $radio_partenaire_ou_region = $request->radio_partenaire_ou_region;
        
        $partenaire_accord_cooperation = $request->partenaire_accord_cooperation;
        $partenaire_pays = $request->partenaire_pays;
        $partenaire_region = $request->partenaire_region;
        
        $etat_accord_cooperation = $request->etat_accord_cooperation;//Operationnel ou non (pour accord de cooperation)

        $where_clauses_accord_cooperation="";
        $where_clauses_partenaires_accord="";
        $where_clauses_beneficiaires_accord="";

                $list_resultats=AccordCooperation::with(["partenaire_beninois",
                "relationship_etablissement_partenaire_beninois",
                "etablissement_cible_accord_cooperation",
                "partenaires","nature_accord"])
                // ->join("partenaires","partenaires.id","=","accord_cooperations.partenaire_beninois_id")
                ->leftJoin("structure_affiliee_partenaires","structure_affiliee_partenaires.id","=","accord_cooperations.etablissement_partenaire_beninois");

                    
               
                if($date_debut){

                    if($date_fin){

                        if($date_debut == $date_fin){

                            $where_clauses_accord_cooperation = "date_signature = '".$date_debut."'";
                        }
                        else{
                            
                            $where_clauses_accord_cooperation = "date_signature between '".$date_debut."' and '".$date_fin."'";
                        }
                    }
                    else{

                        $where_clauses_accord_cooperation = "date_signature >= '".$date_debut."' ";
                    }
                }
                elseif($date_fin){
                    
                    $where_clauses_accord_cooperation = " date_signature <= '".$date_fin."' ";

                }

                
                //initiateur de l'accord
                
                if($partenaire_beninois_initiateur){


                    if(!empty($where_clauses_accord_cooperation)){
                        
                        
                        $where_clauses_accord_cooperation .= " and partenaire_beninois_id = ".$partenaire_beninois_initiateur;
                    }
                    else
                    {
                        $where_clauses_accord_cooperation .= "  partenaire_beninois_id = ".$partenaire_beninois_initiateur;
                        
                    }
                    
                }

                //Nature de l'accord
                
                if($type_accord != "tout"){


                    if(!empty($where_clauses_accord_cooperation)){
                        
                        
                        $where_clauses_accord_cooperation .= " and nature_accord = '".$type_accord."'";
                    }
                    else
                    {
                        $where_clauses_accord_cooperation .= "  nature_accord =  '".$type_accord."'";
                        
                    }
                    
                }

            
                //etablissement initiateur
                if($etablissement_partenaire_beninois_initiateur){
                    
                
                    if(!empty($where_clauses_accord_cooperation)){

                        $where_clauses_accord_cooperation .= " and etablissement_partenaire_beninois = ".$etablissement_partenaire_beninois_initiateur;
                    }
                    else
                    {
                        $where_clauses_accord_cooperation .= "  etablissement_partenaire_beninois = ".$etablissement_partenaire_beninois_initiateur;
                    }

                }


                if(!empty($where_clauses_accord_cooperation)){

                    $list_resultats = $list_resultats->whereRaw($where_clauses_accord_cooperation);
                }
                
                //partenaire beneficiaire
                if($partenaire_beneficiaire){
                    

                    $GLOBALS['where_clauses_beneficiaires_accord'] = "  etabl_cibles_accords.partenaire_id = ".$partenaire_beneficiaire;
                }
                
                //etablissement_partenaire_beneficiaire
                if($etablissement_partenaire_beneficiaire){
                    
                    $GLOBALS['where_clauses_beneficiaires_accord']  .= " and etabl_cibles_accords.structure_affiliee_partenaire_id = ".$etablissement_partenaire_beneficiaire;
                }
                

                if(!empty($GLOBALS['where_clauses_beneficiaires_accord'] )){
                    

                    $list_resultats = $list_resultats->whereExists(function($query){
                        

                        $query->select(DB::raw(1))
                        ->from('etabl_cibles_accords')
                        ->whereColumn("accord_cooperations.id","etabl_cibles_accords.accord_cooperation_id")
                        ->whereRaw($GLOBALS['where_clauses_beneficiaires_accord'] );

                    });
                }

                
                
                //accord_cooperation_partenaire_relationships
                
                if($radio_partenaire_ou_region == "partenaire"){

                    if($partenaire_accord_cooperation){
                        
                        $GLOBALS['where_clauses_partenaires_accord'] = "  accord_cooperation_partenaire_relationships.partenaire_id = ".$partenaire_accord_cooperation;

                        $list_resultats = $list_resultats->whereExists(function($query){
    
                        
                            $query->select(DB::raw(1))
                            ->from('accord_cooperation_partenaire_relationships')
                            ->whereColumn("accord_cooperations.id","accord_cooperation_partenaire_relationships.accord_cooperation_id")
                            ->whereRaw($GLOBALS['where_clauses_partenaires_accord'] );
                        });

                    }
                }
                elseif ($radio_partenaire_ou_region == "pays") {
                    
                   
                    if($partenaire_pays){
                        
                        $GLOBALS['where_clauses_partenaires_accord'] = "  partenaires.pays_id = ".$partenaire_pays;

                        $list_resultats = $list_resultats->whereExists(function($query){
                            $query->select(DB::raw(1))
                            ->from('partenaires')
                            ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
                            ->whereColumn( "accord_cooperation_partenaire_relationships.partenaire_id","=","partenaires.id")
                            ->whereRaw($GLOBALS['where_clauses_partenaires_accord'] );
                     
                        });

                    }
                    
                    
                }
                else{
                    //region du monde

                    if($partenaire_region){
                        
                        $GLOBALS['where_clauses_partenaires_accord']  = " pays.continent = '".$partenaire_region."'";


                            $list_resultats = $list_resultats->whereExists(function($query){
                                $query->select(DB::raw(1))
                                ->from('partenaires')
                                ->join("accord_cooperation_partenaire_relationships","accord_cooperation_partenaire_relationships.accord_cooperation_id","=","accord_cooperations.id")
                                ->join("pays","pays.id","=","partenaires.pays_id")
                                ->whereColumn( "accord_cooperation_partenaire_relationships.partenaire_id","=","partenaires.id")
                                ->whereRaw($GLOBALS['where_clauses_partenaires_accord'] );
                                
                        });


                    }
                }


                //Par rapport à l'état de l'accord de coopération : opérationnalisé ou non
                if($etat_accord_cooperation == "operationnel"){
                    
                    $list_resultats = $list_resultats->whereIn("accord_cooperations.id",function($query){

                        $query->select("accord_cooperation_id")
                        ->from('projets');
                    });
                }
                elseif($etat_accord_cooperation == "non operationnel"){


                    $list_resultats = $list_resultats->whereNotIn("accord_cooperations.id",function($query){

                        $query->select("accord_cooperation_id")
                        ->from('projets');
                    });
                }



        $list_resultats = $list_resultats->groupBy('accord_cooperations.id');

        return $list_resultats;
    }
}
