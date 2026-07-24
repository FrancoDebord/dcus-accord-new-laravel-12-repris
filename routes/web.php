<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();

 /**
  * CREATION DE COMPTE
  */

  Route::get("/ajax/list-etablissement-partenaire-creation-compte",
  "AjaxCreationCompteController@getListEtablissementByPartenaireId")->name("getListEtablissementByPartenaireId");


Route::match(["get","post"],'/',"FrontendController@index")->name("accueil_frontend");
Route::match(["get"],'/search-accord',"FrontendController@rechercher_accord")->name("rechercher_accord");
Route::match(["get"],'/accord-cooperation/{id}-{slug}',"FrontendController@viewAccordCooperation")->name("view_accord");
Route::match(["get"],'/accord-cadre/{id}',"FrontendController@viewAccordCadre")->name("view_accord_cadre");
Route::match(["get"],'/accord/type/{id}-{slug}',"FrontendController@typeAccordCooperation")->name("view_type_accord");
Route::match(["get"],'/download-accord/{id}-{slug}',
"FrontendController@DownloadAccordCooperation")->name("download_accord");
Route::match(["get"],'/download-accord-cadre/{id}-{slug?}',
"FrontendController@DownloadAccordCadre")->name("download_accord_cadre");
Route::match(["get"],'/actualites/{id}-{slug}',"FrontendController@viewNews")->name("viewNews");
Route::match(["get","post"],'/all-news',"FrontendController@allNews")->name("allNews");

Route::match(["get","post"],'/dcus/missions-attributions',
"FrontendController@missionAttribution")->name("missionAttribution");

Route::match(["get"],'/dcus/organigramme',
"FrontendController@organigrammeDCUS")->name("organigramme");

Route::match(["get"],'/dcus/mot-bienvenue',
"FrontendController@pageMotBienvenueDirectrice")->name("motDirectrice");

Route::match(["get"],'/dcus/services-dcus',
"FrontendController@pageServicesDCUS")->name("pageServicesDCUS");

Route::match(["get"],'/dcus/services-dcus/{service_id}-{slug}',
"FrontendController@serviceDCUSDetail")->name("serviceDCUSDetail");

Route::match(["get"],'/partenaires',
"FrontendController@getListPartenaires")->name("getListPartenaires");
Route::match(["get"],'/partenaire/{id}-{slug?}',
"FrontendController@presentationDetailleePartenaire")->name("presentationDetailleePartenaire");

Route::match(["get"],'/cartographie',"FrontendController@map_accord")->name("map_accord");
Route::match(["get"],'/actualites',"FrontendController@actualites")->name("actualites");
Route::match(["get"],'/accords',"FrontendController@accords")->name("accords");
Route::match(["get"],'/contact',"FrontendController@contact")->name("contact");
Route::match(["post"],'/contact',"FrontendController@sendContact")->name("contact.post");

Route::match(["get","post"],'/ajax/statistique_an',
"FrontendController@statistique_an")->name("statistique_an");
Route::match(["get","post"],'/ajax/statistique_nb_accord_partenaire',
"FrontendController@getStatAccordsPartenaire")->name("getStatAccordsPartenaire");
Route::match(["get","post"],'/ajax/pays-visualise',
"FrontendController@getPaysVisualise")->name("getPaysVisualise");
Route::match(["get","post"],'/ajax/nb_accord_par_pays',
"FrontendController@getAllAccordsWithPays")->name("getAllAccordsWithPays");

Route::match(["get","post"],'/ajax/incrementer-nb-vues',
"RequeteAjaxFrontendController@augmenter_nb_vues_accord")->name("augmenter_nb_vues_accord");
Route::match(["get","post"],'/ajax/incrementer-nb-download',
"RequeteAjaxFrontendController@augmenter_nb_download_accord")->name("augmenter_nb_download_accord");




Route::group(['prefix' => 'admin'], function () {
    // Route::get('/dashboard', ["AdminPanelController@index")->name('dashboard');
    // Route::post('/univ/store', ["AdminPanelController@store")->name('univ_store');
    Route::middleware(['auth', 'verified'])->get('/dashboard', "AdminPanelController@index")->name('dashboard');
    Route::middleware(['auth', 'verified'])->post('/univ/store', "AdminPanelController@store")->name('univ_store');


    Route::post("/ajax/deletePartenaire","RequeteAjaxAdminController@softDeletePartenaire")->name("deletePartenaire");


    Route::post("/ajax/deleteStructureAffiliee",
    "RequeteAjaxAdminController@softDeleteStructureAffiliee")->name("softDeleteStructureAffiliee");
    Route::post("/ajax/slugify","RequeteAjaxAdminController@slugify")->name("slugify");
    Route::get("/ajax/list-etablissement-partenaire",
    "RequeteAjaxAdminController@getListEtablissementByPartenaireId")->name("getListEtablissementByPartenaireId");
   
    Route::get("/ajax/list-etablissement-partenaire-index-accord",
    "RequeteAjaxAdminController@getListEtablissementByPartenaireIdIndexAccord")->name("getListEtablissementByPartenaireIdIndexAccord");
   
   
    // Route::get("/ajax/list-etablissement-partenaire","RequeteAjaxAdminController@getListEtablissementByPartenaireId")->name("getListEtablissementByPartenaireId");
   
    Route::get("/ajax/saveListePartenairesAccord",
    "RequeteAjaxAdminController@saveListePartenairesAccord")->name("saveListePartenairesAccord");
    Route::post("/ajax/deletePartenaireAccord",
    "RequeteAjaxAdminController@deletePartenaireAccord")->name("deletePartenaireAccord");
    Route::post("/ajax/saveListeEtablissementsCibleAccord",
    "RequeteAjaxAdminController@saveListeEtablissementsCibleAccord")->name("saveListeEtablissementsCibleAccord");
    Route::post("/ajax/deleteEtablissementCibleAccord",
    "RequeteAjaxAdminController@deleteEtablissementCibleAccord")->name("deleteEtablissementCibleAccord");
    Route::get("/ajax/getEtapeAccordById",
    "RequeteAjaxAdminController@getEtapeAccordById")->name("getEtapeAccordById");
    Route::get("/ajax/getListPartenairesAccordsUL",
    "RequeteAjaxAdminController@getListPartenairesAccordsUL")->name("getListPartenairesAccordsUL");
    Route::get("/ajax/getListEtablissementsCiblesAccordsUL",
    "RequeteAjaxAdminController@getListEtablissementsCiblesAccordsUL")->name("getListEtablissementsCiblesAccordsUL");

    Route::get("/ajax/getListePartenairesAccordsOptionsPourEtablissementsCiblesModal",
    "RequeteAjaxAdminController@getListePartenairesAccordsOptionsPourEtablissementsCiblesModal")
    ->name("getListePartenairesAccordsOptionsPourEtablissementsCiblesModal");
    Route::get("/ajax/getListePartenairesAccordsOptionsPourEtablissementsCiblesModalAddBDD",
    "RequeteAjaxAdmin3Controller@getListePartenairesAccordsOptionsPourEtablissementsCiblesModalAddBDD")
    ->name("getListePartenairesAccordsOptionsPourEtablissementsCiblesModalAddBDD");

    Route::get("/ajax/getListEtablissementOptions","RequeteAjaxAdminController@getListEtablissementOptions")
    ->name("getListEtablissementOptions");
    Route::get("/ajax/getListEtablissementOptionsBDD","RequeteAjaxAdmin3Controller@getListEtablissementOptionsBDD")
    ->name("getListEtablissementOptionsBDD");

    Route::post("/ajax/mettreEnSessionPartenaireBeninois",
    "RequeteAjaxAdminController@mettreEnSessionPartenaireBeninois")
    ->name("mettreEnSessionPartenaireBeninois");


    Route::post("/ajax/mettreEnSessionPartenaireBeneficiaire",
    "RequeteAjaxAdminController@mettreEnSessionPartenaireBeneficiaire")
    ->name("mettreEnSessionPartenaireBeneficiaire");


    Route::get("/ajax/getListePartenairesAccordsOptionsPartenairesModal",
    "RequeteAjaxAdminController@getListePartenairesAccordsOptionsPartenairesModal")
    ->name("getListePartenairesAccordsOptionsPartenairesModal");
    Route::post("/ajax/supprimerAccordCooperation","RequeteAjaxAdminController@supprimerAccordCooperation")
    ->name("supprimerAccordCooperation");

    Route::get("/ajax/verifierPartenairesAccordsEnregistres",
    "RequeteAjaxAdmin3Controller@verifierPartenairesAccordsEnregistres")
    ->name("verifierPartenairesAccordsEnregistres");
    Route::post("/ajax/effacerSessionPartenairesAccords","RequeteAjaxAdmin3Controller@effacerSessionPartenairesAccords")
    ->name("effacerSessionPartenairesAccords");

    Route::get("/ajax/verifierEtablissementsEnregistres",
    "RequeteAjaxAdmin3Controller@verifierEtablissementsEnregistres")
    ->name("verifierEtablissementsEnregistres");
    Route::post("/ajax/effacerSessionEtablissements","RequeteAjaxAdmin3Controller@effacerSessionEtablissements")
    ->name("effacerSessionEtablissements");
    Route::post("/ajax/saveEtablissementsCiblesBDD","RequeteAjaxAdmin3Controller@saveEtablissementsCiblesBDD")
    ->name("saveEtablissementsCiblesBDD");
    Route::post("/ajax/deleteEtablissementCibleFromAccordCooperation",
    "RequeteAjaxAdmin3Controller@deleteEtablissementCibleFromAccordCooperation")
    ->name("deletePartenaireFromAccordCooperation");


    Route::post("/ajax/savePartenairesAccord","RequeteAjaxAdmin3Controller@savePartenairesAccord")
    ->name("savePartenairesAccord");
    Route::post("/ajax/deletePartenaireFromAccordCooperation",
    "RequeteAjaxAdmin3Controller@deletePartenaireFromAccordCooperation")->name("deletePartenaireFromAccordCooperation");


    Route::post("/ajax/mettreEnSessionObjectifSpecifique",
    "RequeteAjaxAdminController@mettreEnSessionObjectifSpecifique")
    ->name("mettreEnSessionObjectifSpecifique");
    Route::get("/ajax/getListObjectifsSpecifiquesUL",
    "RequeteAjaxAdminController@getListObjectifsSpecifiquesUL")
    ->name("getListObjectifsSpecifiquesUL");
    Route::post("/ajax/deleteObjectifSpecifique",
    "RequeteAjaxAdminController@deleteObjectifSpecifique")
    ->name("deleteObjectifSpecifique");
    Route::post("/ajax/supprimerProjet","RequeteAjaxAdminController@supprimerProjet")
    ->name("supprimerProjet");

    
    Route::get("/ajax/getListePartenairesAccord","RequeteAjaxAdminController@getListPartenairesAccord")
    ->name("getListPartenairesAccord");

    Route::post("/ajax/mettreEnSessionResultatAttendu","RequeteAjaxAdminController@mettreEnSessionResultatAttendu")
    ->name("mettreEnSessionResultatAttendu");
    Route::get("/ajax/getListResultatsAttendusUL","RequeteAjaxAdminController@getListResultatsAttendusUL")
    ->name("getListResultatsAttendusUL");
    Route::post("/ajax/deleteResultatAttendu","RequeteAjaxAdminController@deleteResultatAttendu")
    ->name("deleteResultatAttendu");


    //ajax pour actions de projet
    Route::get("/ajax/getListObjectifsSpecifiquesProjet",
    "RequeteAjaxAdminController@getListObjectifsSpecifiquesProjet")
    ->name("getListObjectifsSpecifiquesProjet");


    Route::post("/ajax/mettreEnSessionAction","RequeteAjaxAdminController@mettreEnSessionAction")
    ->name("mettreEnSessionAction");
    Route::get("/ajax/getListActionsUL","RequeteAjaxAdminController@getListActionsUL")
    ->name("getListActionsUL");
    Route::post("/ajax/deleteAction","RequeteAjaxAdminController@deleteAction")
    ->name("deleteAction");
    Route::get("/ajax/verifierSiActionsEnregistrees",
    "RequeteAjaxAdminController@verifierSiActionsEnregistrees")
    ->name("verifierSiActionsEnregistrees");

    Route::post("/ajax/enregistrerActionsObjectifSpecifique",
    "RequeteAjaxAdminController@enregistrerActionsObjectifSpecifique")
    ->name("enregistrerActionsObjectifSpecifique");
    Route::post("/ajax/effacerSessionActions","RequeteAjaxAdminController@effacerSessionActions")
    ->name("effacerSessionActions");
    Route::post("/ajax/supprimerActionFromBaseDeDonnees","RequeteAjaxAdminController@supprimerActionFromBaseDeDonnees")
    ->name("supprimerActionFromBaseDeDonnees");
    Route::post("/ajax/supprimerObjectifSpecifiqueFromBaseDeDonnees",
    "RequeteAjaxAdminController@supprimerObjectifSpecifiqueFromBaseDeDonnees")
    ->name("supprimerObjectifSpecifiqueFromBaseDeDonnees");


    //ajout objectif spécifique et resultat attendu directement dans la base de données
    Route::post("/ajax/mettreEnSessionObjectifsSpecifiquesBDD",
    "RequeteAjaxAdminController@mettreEnSessionObjectifsSpecifiquesBDD")
    ->name("mettreEnSessionObjectifsSpecifiquesBDD");
    Route::post("/ajax/mettreEnSessionResultatsAttendusBDD",
    "RequeteAjaxAdminController@mettreEnSessionResultatsAttendusBDD")->name("mettreEnSessionResultatsAttendusBDD");
    Route::post("/ajax/effacerSessionObjectifsSpecifiques",
    "RequeteAjaxAdminController@effacerSessionObjectifsSpecifiques")->name("effacerSessionObjectifsSpecifiques");
    Route::post("/ajax/effacerSessionResultatsAttendus",
    "RequeteAjaxAdminController@effacerSessionResultatsAttendus")->name("effacerSessionResultatsAttendus");

    Route::get("/ajax/verifierSiObjectifsSpecifiquesEnregistres",
    "RequeteAjaxAdminController@verifierSiObjectifsSpecifiquesEnregistres")
    ->name("verifierSiObjectifsSpecifiquesEnregistres");
    Route::get("/ajax/verifierSiResultatsAttendusEnregistres",
    "RequeteAjaxAdminController@verifierSiResultatsAttendusEnregistres")
    ->name("verifierSiResultatsAttendusEnregistres");

    Route::post("/ajax/deleteObjectifSpecifiqueDialog",
    "RequeteAjaxAdminController@deleteObjectifSpecifiqueDialog")
    ->name("deleteObjectifSpecifiqueDialog");
    Route::post("/ajax/deleteResultatAttenduDialog",
    "RequeteAjaxAdminController@deleteResultatAttenduDialog")
    ->name("deleteResultatAttenduDialog");

    Route::post("/ajax/enregistrerObjectifsSpecifiquesProjet",
    "RequeteAjaxAdminController@enregistrerObjectifsSpecifiquesProjet")->name("enregistrerObjectifsSpecifiquesProjet");
    Route::post("/ajax/enregistrerResultatsAttendusProjet",
    "RequeteAjaxAdminController@enregistrerResultatsAttendusProjet")->name("enregistrerResultatsAttendusProjet");

    Route::post("/ajax/editerIntituleObjectif",
    "RequeteAjaxAdminController@editerIntituleObjectif")->name("editerIntituleObjectif");
    Route::post("/ajax/editerIntituleAction",
    "RequeteAjaxAdminController@editerIntituleAction")->name("editerIntituleAction");







    /**#####################################################################################
     *
     *
     *    LES ROUTES AJAX SUR REQUETEAJAX2CONTROLLER
     *
     * ####################################################################################*/

    Route::get("/ajax/getListObjectifSpecifiquesProjet",
    "RequeteAjaxAdmin2Controller@getListObjectifSpecifiquesProjet")
    ->name("getListObjectifSpecifiquesProjet");
    Route::get("/ajax/getListActionsObjectifSpecifique",
    "RequeteAjaxAdmin2Controller@getListActionsObjectifSpecifique")
    ->name("getListActionsObjectifSpecifique");
    Route::get("/ajax/verifierSiActivitesEnregistrees",
    "RequeteAjaxAdmin2Controller@verifierSiActivitesEnregistrees")
    ->name("verifierSiActivitesEnregistrees");
    Route::post("/ajax/effacerSessionActivites",
    "RequeteAjaxAdmin2Controller@effacerSessionActivites")
    ->name("effacerSessionActivites");
    Route::post("/ajax/mettreEnSessionActivite",
    "RequeteAjaxAdmin2Controller@mettreEnSessionActivite")
    ->name("mettreEnSessionActivite");
    Route::post("/ajax/deleteActiviteDialog",
    "RequeteAjaxAdmin2Controller@deleteActiviteDialog")
    ->name("deleteActiviteDialog");
    Route::post("/ajax/enregistrerActivitesAction",
    "RequeteAjaxAdmin2Controller@enregistrerActivitesAction")
    ->name("enregistrerActivitesAction");
    Route::post("/ajax/supprimerActiviteFromBaseDeDonnees",
    "RequeteAjaxAdmin2Controller@supprimerActiviteFromBaseDeDonnees")
    ->name("supprimerActiviteFromBaseDeDonnees");
    Route::post("/ajax/editerIntituleActivite","RequeteAjaxAdmin2Controller@editerIntituleActivite")
    ->name("editerIntituleActivite");



    /**##############################################################################################
     *
     *              GESTION DES REQUETES AJAX SUR TACHES
     *
     * ###############################################################################################*/

    Route::get("/ajax/getProjetListParAccordId","RequeteAjaxAdminTacheController@getProjetListParAccordId")
    ->name("getProjetListParAccordId");
    Route::get("/ajax/getListActionsObjectifSpecifiqueTache",
    "RequeteAjaxAdminTacheController@getListActionsObjectifSpecifiqueTache")
    ->name("getListActionsObjectifSpecifiqueTache");
    Route::get("/ajax/getListActivitesAction","RequeteAjaxAdminTacheController@getListActivitesAction")
    ->name("getListActivitesAction");
    Route::get("/ajax/getListTachesActivite",
    "RequeteAjaxAdminTacheController@getListTachesActivite")
    ->name("getListTachesActivite");
    Route::post("/ajax/mettreEnSessionActiviteSelectionnee",
    "RequeteAjaxAdminTacheController@mettreEnSessionActiviteSelectionnee")
    ->name("mettreEnSessionActiviteSelectionnee");
    Route::post("/ajax/supprimerTacheBaseDeDonnees","RequeteAjaxAdminTacheController@supprimerTacheBaseDeDonnees")
    ->name("supprimerTacheBaseDeDonnees");
    Route::post("/ajax/editerIntituleATache","RequeteAjaxAdminTacheController@editerIntituleATache")
    ->name("editerIntituleATache");
    Route::post("/ajax/modifierPourcentageExecutionTache",
    "RequeteAjaxAdminTacheController@modifierPourcentageExecutionTache")
    ->name("modifierPourcentageExecutionTache");



    /**##########################################################################
     *
     * AUTRES REQUETES SUR REQUETEAJAXADMIN3CONTROLLER
     *########################################################################## */
    Route::get("/ajax/getListPartenairesAccord","RequeteAjaxAdmin3Controller@getListPartenairesAccord")
    ->name("getListPartenairesAccord");



    // route plus
    Route::post("/ajax/deleteActivite","RequeteAjaxPlusController@softDeleteAciviteHP")->name("deleteActivite");
    Route::post("/ajax/deleteEtudiant","RequeteAjaxPlusController@softDeleteEtudiant")->name("deleteEtudiant");
    Route::post("/ajax/softDeleteEnseignant","RequeteAjaxPlusController@softDeleteEnseignant")
    ->name("softDeleteEnseignant");
    Route::post("/ajax/deleteParticipant","RequeteAjaxPlusController@softDeleteParticipant")->name("deleteParticipant");
    Route::post("/ajax/deleteNews","RequeteAjaxAdmin3Controller@deleteNews")->name("deleteNews");
    Route::post("/ajax/deleteBourse","RequeteAjaxAdmin3Controller@deleteBourse")->name("deleteBourse");


    Route::get("/ajax/getInfosTotalAccordsLineChartAccueil",
    "RequeteAjaxAdminController@getInfosTotalAccordsLineChartAccueil")
    ->name("getInfosTotalAccordsLineChartAccueil");


    /** ################################################################################################
     *  REQUETE AJAX SUR LES BESOINS DES UNIVERSITES
     * #################################################################################################*/

    Route::get("/ajax/getStructuresAffilieesDemandeurBesoin",
    "RequeteAjaxBesoinUniversiteController@getStructuresAffilieesDemandeurBesoin")
    ->name("getStructuresAffilieesDemandeurBesoin");



    /**  ##############################################################################################
     *
     * GESTION DES ENREGISTREMENTS, MODIFICATION ET SUPPRESSION DES ELEMENTS DE PARAMETRAGES
     *############################################################################################ */

    Route::match(["post","get"], "/ajax/create-or-update-etape-accord",
    "ParametrageStoreController@createOrUpdateEtapeAccord")
    ->name("createOrUpdateEtapeAccord");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-etape-accord",
    "ParametrageStoreController@activerDesactiverEtapeAccord")
    ->name("activerDesactiverEtapeAccord");
    Route::match(["post","get"], "/ajax/supprimer-etape-accord","ParametrageStoreController@supprimerEtapeAccord")
    ->name("supprimerEtapeAccord");

    Route::match(["post","get"], "/ajax/create-or-update-nature-accord",
    "NatureAccordController@createOrUpdateNatureAccord")
    ->name("createOrUpdateNatureAccord");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-nature-accord",
    "NatureAccordController@activerDesactiverNatureAccord")
    ->name("activerDesactiverNatureAccord");
    Route::match(["post","get"], "/ajax/supprimer-nature-accord","NatureAccordController@supprimerNatureAccord")
    ->name("supprimerNatureAccord");

    Route::match(["post","get"], "/ajax/create-or-update-obj-plan",
    "ObjectifPlanStrategiqueController@createOrUpdateObjectifPlanStrategique")
    ->name("createOrUpdateObjectifPlanStrategique");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-obj-plan",
    "ObjectifPlanStrategiqueController@activerDesactiverObjectifPlanStrategique")
    ->name("activerDesactiverObjectifPlanStrategique");
    Route::match(["post","get"], "/ajax/supprimer-obj-plan",
    "ObjectifPlanStrategiqueController@supprimerObjectifPlanStrategique")
    ->name("supprimerObjectifPlanStrategique");

    Route::match(["post","get"], "/ajax/create-or-update-organe-tutelle",
    "OrganeTutelleController@createOrUpdateOrganeTutelle")
    ->name("createOrUpdateOrganeTutelle");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-organe-tutelle",
    "OrganeTutelleController@activerDesactiverOrganeTutelle")
    ->name("activerDesactiverOrganeTutelle");
    Route::match(["post","get"], "/ajax/supprimer-organe-tutelle","OrganeTutelleController@supprimerOrganeTutelle")
    ->name("supprimerOrganeTutelle");

    Route::match(["post","get"], "/ajax/create-or-update-pilier","PilierController@createOrUpdatePilier")
    ->name("createOrUpdatePilier");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-pilier","PilierController@activerDesactiverPilier")
    ->name("activerDesactiverPilier");
    Route::match(["post","get"], "/ajax/supprimer-pilier","PilierController@supprimerPilier")->name("supprimerPilier");

    Route::match(["post","get"], "/ajax/create-or-update-axe","AxeController@createOrUpdateAxe")
    ->name("createOrUpdateAxe");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-axe","AxeController@activerDesactiverAxe")
    ->name("activerDesactiverAxe");
    Route::match(["post","get"], "/ajax/supprimer-axe","AxeController@supprimerAxe")
    ->name("supprimerAxe");

    Route::match(["post","get"], "/ajax/create-or-update-odd","ODDController@createOrUpdateOdd")
    ->name("createOrUpdateOdd");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-odd","ODDController@activerDesactiverOdd")
    ->name("activerDesactiverOdd");
    Route::match(["post","get"], "/ajax/supprimer-odd","ODDController@supprimerOdd")
    ->name("supprimerOdd");

    Route::match(["post","get"], "/ajax/create-or-update-pnd","PNDController@createOrUpdatePnd")
    ->name("createOrUpdatePnd");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-pnd","PNDController@activerDesactiverPnd")
    ->name("activerDesactiverPnd");
    Route::match(["post","get"], "/ajax/supprimer-pnd","PNDController@supprimerPnd")
    ->name("supprimerPnd");

    Route::match(["post","get"], "/ajax/create-or-update-secteur","SecteurActiviteController@createOrUpdateSecteur")
    ->name("createOrUpdateSecteur");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-secteur",
    "SecteurActiviteController@activerDesactiverSecteur")
    ->name("activerDesactiverSecteur");
    Route::match(["post","get"], "/ajax/supprimer-secteur","SecteurActiviteController@supprimerSecteur")
    ->name("supprimerSecteur");

    Route::match(["post","get"], "/ajax/create-or-update-type-besoin","TypeBesoinController@createOrUpdateTypeBesoin")
    ->name("createOrUpdateTypeBesoin");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-type-besoin",
    "TypeBesoinController@activerDesactiverTypeBesoin")
    ->name("activerDesactiverTypeBesoin");
    Route::match(["post","get"], "/ajax/supprimer-type-besoin","TypeBesoinController@supprimerTypeBesoin")
    ->name("supprimerTypeBesoin");

    /**##############################################################################################
     *
     *              GESTION DES REQUETES AJAX SUR BESOINS DES UNIVERSITES
     *
     * ###############################################################################################*/
    Route::post("/ajax/Partenaireparregion",
    "RequeteAjaxAdminBesoinsUnivController@getlistpartenairepotregion")
    ->name("getlistpartenairepotregion");
    Route::post("/ajax/mettreSessionPartenairePotentiel",
    "RequeteAjaxAdminBesoinsUnivController@mettreSessionPartenairePotentiel")
    ->name("mettreSessionPartenairePotentiel");
    Route::post("/ajax/mettreSessionListBesoin",
    "RequeteAjaxAdminBesoinsUnivController@mettreSessionListBesoin")
    ->name("mettreSessionListBesoin");
    Route::post("/ajax/supprimerPartenairePotentiel",
    "RequeteAjaxAdminBesoinsUnivController@supprimerPartenairePotentiel")
    ->name("supprimerPartenairePotentiel");
    Route::get("/ajax/getListPartenairesPotentielsOL",
    "RequeteAjaxAdminBesoinsUnivController@getListPartenairesPotentielsOL")
    ->name("getListPartenairesPotentielsOL");
    Route::get("/ajax/getListBesoinOL","RequeteAjaxAdminBesoinsUnivController@getListBesoinOL")
    ->name("getListBesoinOL");



    Route::resources(

        [
            "partenaire"=>"PartenaireController",
            "structure-partenaire"=>"StructureAffilieePartenaireController",
            "activitehorsprojet"=>"ActiviteHorsProjetController",
            "accord-cooperation"=>"AccordCooperationController",
            "accord-cadre"=>"AccordCadreController",
            "projet"=>"ProjetController",
            "news"=>"ActualiteController",
            "bourse"=>"BourseController",
            "objectif-specifique"=>"ObjectifSepcifiqueController",
            "actions"=>"ActionProjetController",
            "activites"=>"ActiviteActionProjetController",
            "taches-activites"=>"TacheActiviteController",


            "participant"=>"ParticipantsController",
            "etudiant"=>"EtudiantsInternationauxController",
            "enseignant"=>"EnseignantsInternationauxController",
            "besoinUniv"=>"BesoinUniversiteController",
            "besoin"=>"BesoinController"
            ]
    );


    /**#####################################################
     * GESTION DES UTILISATEURS AVEC LES DROITS
     *##################################################### */
    Route::get("/parametrages/gerer-droits-utilisateur",
    "GererUtilisateurController@index")->name("index_gerer_utilisateur");
    Route::match(["get","post"],"/parametrages/gerer-utilisateur/create-user-role",
    "GererUtilisateurController@createUserRightsForm")->name("createUserRightsForm");
    Route::match(["get","post"],"/parametrages/gerer-utilisateur/save-rights",
    "GererUtilisateurController@sauvegarderDroitsUtilisateur")->name("sauvegarderDroitsUtilisateur");
    Route::match(["get","post"],"/parametrages/gerer-utilisateur/mettre-en-session-droit-clique",
    "GererUtilisateurController@mettreEnSessionDroitClique")->name("mettreEnSessionDroitClique");
    Route::match(["get","post"],"/parametrages/gerer-utilisateur/detruire-session-droits",
    "GererUtilisateurController@reinitialiserDroits")->name("reinitialiserDroits");
    Route::get("/parametrages/gerer-utilisateur","GererUtilisateurController@listUtilisateur")->name("listUtilisateur");
    Route::post("/ajax/parametrages/attribuer-droit","GererUtilisateurController@attribuerDroitUtilisateur")
    ->name("attribuerDroitUtilisateur");
    Route::post("/ajax/parametrages/retirer-role","GererUtilisateurController@retirerRoleUtilisateur")
    ->name("retirerRoleUtilisateur");
    Route::post("/ajax/parametrages/modifier-nom","GererUtilisateurController@modifierNomUtilisateur")
    ->name("modifierNomUtilisateur");
    Route::post("/ajax/parametrages/activer-desactiver-compte",
    "GererUtilisateurController@desactiverOuActiverCompteUtilisateur")
    ->name("desactiverOuActiverCompteUtilisateur");
    Route::post("/ajax/parametrages/supprimer-compte","GererUtilisateurController@supprimerCompteUtilisateur")
    ->name("supprimerCompteUtilisateur");

    Route::post("/ajax/type-besoin/create","TypeBesoinController@sauvegarderTypeBesoinsParDefaut")
    ->name("sauvegarderTypeBesoinsParDefaut");



    /**
     * Paramétrage : Niveau Général
     */
    Route::get("/parametrages/list-pays","ParametrageController@getListPays")->name("getListPays");
    Route::get("/parametrages/list-departements","ParametrageController@getListDepartement")
    ->name("getListDepartement");
    Route::get("/parametrages/list-communes","ParametrageController@getListCommunes")
    ->name("getListCommunes");
    Route::get("/parametrages/list-arrondissements","ParametrageController@getListArrondissemnts")
    ->name("getListArrondissemnts");
    Route::get("/parametrages/list-villages","ParametrageController@getListVillages")->name("getListVillages");
    Route::get("/parametrages/list-etapes-accords","ParametrageController@getListEtapeAccord")
    ->name("getListEtapeAccord");
    Route::get("/parametrages/list-nature-accords","ParametrageController@getListNatureAccord")
    ->name("getListNatureAccord");
    Route::get("/parametrages/list-objectif-plan-strategique","ParametrageController@getListObjectifPlanStrategique")
    ->name("getListObjectifPlanStrategique");
    Route::get("/parametrages/list-organes-tutelle","ParametrageController@getListOrganesTutelle")
    ->name("getListOrganesTutelle");
    Route::get("/parametrages/list-piliers","ParametrageController@getListPiliers")->name("getListPiliers");
    Route::get("/parametrages/list-axes","ParametrageController@getListAxes")->name("getListAxes");
    Route::get("/parametrages/list-odd","ParametrageController@getListODD")->name("getListODD");
    Route::get("/parametrages/list-pnd","ParametrageController@getListPND")->name("getListPND");
    Route::get("/parametrages/list-secteur-activite","ParametrageController@getListSecteurActivite")
    ->name("getListSecteurActivite");
    Route::get("/parametrages/list-type-besoin","ParametrageController@getListTypeBesoins")->name("getListTypeBesoins");

    /**#############################################################################
     * ROUTE POUR LES STATISTIQUES
    ###############################################################################*/

    Route::get("/accord-cooperation/{id_accord}/detail-projets","DetailInfoAccordController@detailListProjetsAccords")
    ->name("detailListProjetsAccords");
    Route::get("/detail-objectifs-specifiques","DetailInfoAccordController@detailObjectifsSpecifiquesProjetAccord")
    ->name("detailObjectifsSpecifiquesProjetAccord");
    Route::get("/detail-actions","DetailInfoAccordController@detailActionsObjectifSpecifiqueProjetAccord")
    ->name("detailActionsObjectifSpecifiqueProjetAccord");
    Route::get("/detail-activites","DetailInfoAccordController@detailActivitesActionsObjectifSpecifiqueProjetAccord")
    ->name("detailActivitesActionsObjectifSpecifiqueProjetAccord");
    Route::get("/detail-taches","DetailInfoAccordController@detailTachesActivitesActionsObjectifSpecifiqueProjetAccord")
    ->name("detailTachesActivitesActionsObjectifSpecifiqueProjetAccord");
    
    
    Route::get("/accords-operationnels","ProjetAccordOperationnelController@index")
    ->name("projets_accords_operationnels");


    Route::get("interrogation-accord","InterrogationAccordController@index")->name("interrogation-accord.index");


    Route::get("/ajax/getPartenairesAccordCadre",
    "RequeteAjaxAccordCadreController@getListePartenairesMultilateralOrPays")
    ->name("getListePartenairesMultilateralOrPays");
    Route::post("/ajax/supprimerAccordCadre","RequeteAjaxAccordCadreController@supprimerAccordCadre")
    ->name("supprimerAccordCadre");

    Route::get("/ajax/getElementsCriteriaForPartenaireAndRegion",
    "RequeteAjaxInterrogationAccordController@getElementsCriteriaForPartenaireAndRegion")
    ->name("getElementsCriteriaForPartenaireAndRegion");


    Route::get("/ajax/rechercherAccordByCriteria",
    "InterrogationAccordController@rechercherAccordByCriteria")->name("rechercherAccordByCriteria");

    Route::post("/ajax/mettreEnSessionTypeAccordChoisi",
    "RequeteAjaxInterrogationAccordController@mettreEnSessionTypeAccordChoisi")
    ->name("mettreEnSessionTypeAccordChoisi");
    
    Route::get("/ajax/getInformationsStatistiquesBar",
    "RequeteAjaxInterrogationAccordController@getInformationsStatistiquesBar")
    ->name("getInformationsStatistiquesBar");
    Route::get("/ajax/getInformationsStatistiquesPie",
    "RequeteAjaxInterrogationAccordController@getInformationsStatistiquesPie")
    ->name("getInformationsStatistiquesPie");
    Route::get("/ajax/getInformationsStatistiquesLine",
    "RequeteAjaxInterrogationAccordController@getInformationsStatistiquesLine")
    ->name("getInformationsStatistiquesLine");
});




/**
 * GESTION DES PDF ET DES ETATS
 */

Route::get("/admin/pdf-test","GenerateurPDFController@genererPDFTest")->name("genererPDFTest");
Route::get("/admin/genererPDFAccord","GenerateurPDFController@genererPDFAccord")->name("genererPDFAccord");
Route::get("/admin/genererPDFProjet","GenerateurPDFController@genererPDFProjet")->name("genererPDFProjet");

Route::get("/admin/inserer-pays","MigrationDataDCUSController@insererPays")->name("insererPays");
Route::get("/admin/inserer-partenaire","MigrationDataDCUSController@insererPartenaire")->name("insererPartenaire");
Route::get("/admin/inserer-partenaire3","MigrationDataDCUSController@insererPartenaireVersion3")
->name("insererPartenaireVersion3");
Route::get("/admin/inserer-etablissement","MigrationDataDCUSController@insererEtablissementCSV")
->name("insererEtablissementCSV");
Route::get("/admin/inserer-accord","MigrationDataDCUSController@InsererAccordCooperationCSV")
->name("InsererAccordCooperationCSV");


/**
 * Insertion des communes, arrondissements et villages
 */

Route::get("/admin/inserer-communes","MigrationLocalitesBeninController@insererCommune")->name("insererCommune");
Route::get("/admin/inserer-arrondissements","MigrationLocalitesBeninController@insererArrondissements")
->name("insererArrondissements");
Route::get("/admin/inserer-pays-ou-update-gps","MigrationLocalitesBeninController@updatePaysWithCoordonneesGPS")
->name("updatePaysWithCoordonneesGPS");


/**
 * Rechercher partenaire
 */

 Route::get("/admin/rechercher-partenaire","RechercherPartenaireController@rechercherPartenaire")
 ->name("rechercherPartenaire");
 Route::get("/admin/recueil-accord","RecueilAccordController@recueilAccord")
 ->name("recueilAccord");
 Route::get("/admin/recueil-accord/imprimer-accord-cadre","RecueilAccordController@imprimerRecueilAccordCadre")
 ->name("imprimerRecueilAccordCadre");


 /**
  * Mettre à jour la table Pays
  */
 Route::get("/admin/mettre-a-jour-pays","MigrationLocalitesBeninController@MettreAjourTablePays")
 ->name("MettreAjourTablePays");
 Route::get("/admin/ajax/creation-compte","RequeteAjaxCreationCompteController@getListStructuresAffiliees")
 ->name("getListStructuresAffiliees");

 Route::get("/admin/contact-message","ContactMessageController@index")->name("ContactMessageController");


 require __DIR__."/routes_supplementaires.php";
