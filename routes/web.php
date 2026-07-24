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

Route::match(["get"],'/nos-partenaires',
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
    // Route::get('/dashboard', ["Admin\AdminPanelController@index")->name('dashboard');
    // Route::post('/univ/store', ["Admin\AdminPanelController@store")->name('univ_store');
    Route::middleware(['auth', 'verified'])->get('/dashboard', "Admin\AdminPanelController@index")->name('dashboard');
    Route::middleware(['auth', 'verified'])->post('/univ/store', "Admin\AdminPanelController@store")->name('univ_store');


    Route::post("/ajax/deletePartenaire","Admin\RequeteAjaxAdminController@softDeletePartenaire")->name("deletePartenaire");


    Route::post("/ajax/deleteStructureAffiliee",
    "Admin\RequeteAjaxAdminController@softDeleteStructureAffiliee")->name("softDeleteStructureAffiliee");
    Route::post("/ajax/slugify","Admin\RequeteAjaxAdminController@slugify")->name("slugify");
    Route::get("/ajax/list-etablissement-partenaire",
    "Admin\RequeteAjaxAdminController@getListEtablissementByPartenaireId")->name("getListEtablissementByPartenaireId");
   
    Route::get("/ajax/list-etablissement-partenaire-index-accord",
    "Admin\RequeteAjaxAdminController@getListEtablissementByPartenaireIdIndexAccord")->name("getListEtablissementByPartenaireIdIndexAccord");
   
   
    // Route::get("/ajax/list-etablissement-partenaire","Admin\RequeteAjaxAdminController@getListEtablissementByPartenaireId")->name("getListEtablissementByPartenaireId");
   
    Route::get("/ajax/saveListePartenairesAccord",
    "Admin\RequeteAjaxAdminController@saveListePartenairesAccord")->name("saveListePartenairesAccord");
    Route::post("/ajax/deletePartenaireAccord",
    "Admin\RequeteAjaxAdminController@deletePartenaireAccord")->name("deletePartenaireAccord");
    Route::post("/ajax/saveListeEtablissementsCibleAccord",
    "Admin\RequeteAjaxAdminController@saveListeEtablissementsCibleAccord")->name("saveListeEtablissementsCibleAccord");
    Route::post("/ajax/deleteEtablissementCibleAccord",
    "Admin\RequeteAjaxAdminController@deleteEtablissementCibleAccord")->name("deleteEtablissementCibleAccord");
    Route::get("/ajax/getEtapeAccordById",
    "Admin\RequeteAjaxAdminController@getEtapeAccordById")->name("getEtapeAccordById");
    Route::get("/ajax/getListPartenairesAccordsUL",
    "Admin\RequeteAjaxAdminController@getListPartenairesAccordsUL")->name("getListPartenairesAccordsUL");
    Route::get("/ajax/getListEtablissementsCiblesAccordsUL",
    "Admin\RequeteAjaxAdminController@getListEtablissementsCiblesAccordsUL")->name("getListEtablissementsCiblesAccordsUL");

    Route::get("/ajax/getListePartenairesAccordsOptionsPourEtablissementsCiblesModal",
    "Admin\RequeteAjaxAdminController@getListePartenairesAccordsOptionsPourEtablissementsCiblesModal")
    ->name("getListePartenairesAccordsOptionsPourEtablissementsCiblesModal");
    Route::get("/ajax/getListePartenairesAccordsOptionsPourEtablissementsCiblesModalAddBDD",
    "Admin\RequeteAjaxAdmin3Controller@getListePartenairesAccordsOptionsPourEtablissementsCiblesModalAddBDD")
    ->name("getListePartenairesAccordsOptionsPourEtablissementsCiblesModalAddBDD");

    Route::get("/ajax/getListEtablissementOptions","Admin\RequeteAjaxAdminController@getListEtablissementOptions")
    ->name("getListEtablissementOptions");
    Route::get("/ajax/getListEtablissementOptionsBDD","Admin\RequeteAjaxAdmin3Controller@getListEtablissementOptionsBDD")
    ->name("getListEtablissementOptionsBDD");

    Route::post("/ajax/mettreEnSessionPartenaireBeninois",
    "Admin\RequeteAjaxAdminController@mettreEnSessionPartenaireBeninois")
    ->name("mettreEnSessionPartenaireBeninois");


    Route::post("/ajax/mettreEnSessionPartenaireBeneficiaire",
    "Admin\RequeteAjaxAdminController@mettreEnSessionPartenaireBeneficiaire")
    ->name("mettreEnSessionPartenaireBeneficiaire");


    Route::get("/ajax/getListePartenairesAccordsOptionsPartenairesModal",
    "Admin\RequeteAjaxAdminController@getListePartenairesAccordsOptionsPartenairesModal")
    ->name("getListePartenairesAccordsOptionsPartenairesModal");
    Route::post("/ajax/supprimerAccordCooperation","Admin\RequeteAjaxAdminController@supprimerAccordCooperation")
    ->name("supprimerAccordCooperation");

    Route::get("/ajax/verifierPartenairesAccordsEnregistres",
    "Admin\RequeteAjaxAdmin3Controller@verifierPartenairesAccordsEnregistres")
    ->name("verifierPartenairesAccordsEnregistres");
    Route::post("/ajax/effacerSessionPartenairesAccords","Admin\RequeteAjaxAdmin3Controller@effacerSessionPartenairesAccords")
    ->name("effacerSessionPartenairesAccords");

    Route::get("/ajax/verifierEtablissementsEnregistres",
    "Admin\RequeteAjaxAdmin3Controller@verifierEtablissementsEnregistres")
    ->name("verifierEtablissementsEnregistres");
    Route::post("/ajax/effacerSessionEtablissements","Admin\RequeteAjaxAdmin3Controller@effacerSessionEtablissements")
    ->name("effacerSessionEtablissements");
    Route::post("/ajax/saveEtablissementsCiblesBDD","Admin\RequeteAjaxAdmin3Controller@saveEtablissementsCiblesBDD")
    ->name("saveEtablissementsCiblesBDD");
    Route::post("/ajax/deleteEtablissementCibleFromAccordCooperation",
    "Admin\RequeteAjaxAdmin3Controller@deleteEtablissementCibleFromAccordCooperation")
    ->name("deletePartenaireFromAccordCooperation");


    Route::post("/ajax/savePartenairesAccord","Admin\RequeteAjaxAdmin3Controller@savePartenairesAccord")
    ->name("savePartenairesAccord");
    Route::post("/ajax/deletePartenaireFromAccordCooperation",
    "Admin\RequeteAjaxAdmin3Controller@deletePartenaireFromAccordCooperation")->name("deletePartenaireFromAccordCooperation");


    Route::post("/ajax/mettreEnSessionObjectifSpecifique",
    "Admin\RequeteAjaxAdminController@mettreEnSessionObjectifSpecifique")
    ->name("mettreEnSessionObjectifSpecifique");
    Route::get("/ajax/getListObjectifsSpecifiquesUL",
    "Admin\RequeteAjaxAdminController@getListObjectifsSpecifiquesUL")
    ->name("getListObjectifsSpecifiquesUL");
    Route::post("/ajax/deleteObjectifSpecifique",
    "Admin\RequeteAjaxAdminController@deleteObjectifSpecifique")
    ->name("deleteObjectifSpecifique");
    Route::post("/ajax/supprimerProjet","Admin\RequeteAjaxAdminController@supprimerProjet")
    ->name("supprimerProjet");

    
    Route::get("/ajax/getListePartenairesAccord","Admin\RequeteAjaxAdminController@getListPartenairesAccord")
    ->name("getListPartenairesAccord");

    Route::post("/ajax/mettreEnSessionResultatAttendu","Admin\RequeteAjaxAdminController@mettreEnSessionResultatAttendu")
    ->name("mettreEnSessionResultatAttendu");
    Route::get("/ajax/getListResultatsAttendusUL","Admin\RequeteAjaxAdminController@getListResultatsAttendusUL")
    ->name("getListResultatsAttendusUL");
    Route::post("/ajax/deleteResultatAttendu","Admin\RequeteAjaxAdminController@deleteResultatAttendu")
    ->name("deleteResultatAttendu");


    //ajax pour actions de projet
    Route::get("/ajax/getListObjectifsSpecifiquesProjet",
    "Admin\RequeteAjaxAdminController@getListObjectifsSpecifiquesProjet")
    ->name("getListObjectifsSpecifiquesProjet");


    Route::post("/ajax/mettreEnSessionAction","Admin\RequeteAjaxAdminController@mettreEnSessionAction")
    ->name("mettreEnSessionAction");
    Route::get("/ajax/getListActionsUL","Admin\RequeteAjaxAdminController@getListActionsUL")
    ->name("getListActionsUL");
    Route::post("/ajax/deleteAction","Admin\RequeteAjaxAdminController@deleteAction")
    ->name("deleteAction");
    Route::get("/ajax/verifierSiActionsEnregistrees",
    "Admin\RequeteAjaxAdminController@verifierSiActionsEnregistrees")
    ->name("verifierSiActionsEnregistrees");

    Route::post("/ajax/enregistrerActionsObjectifSpecifique",
    "Admin\RequeteAjaxAdminController@enregistrerActionsObjectifSpecifique")
    ->name("enregistrerActionsObjectifSpecifique");
    Route::post("/ajax/effacerSessionActions","Admin\RequeteAjaxAdminController@effacerSessionActions")
    ->name("effacerSessionActions");
    Route::post("/ajax/supprimerActionFromBaseDeDonnees","Admin\RequeteAjaxAdminController@supprimerActionFromBaseDeDonnees")
    ->name("supprimerActionFromBaseDeDonnees");
    Route::post("/ajax/supprimerObjectifSpecifiqueFromBaseDeDonnees",
    "Admin\RequeteAjaxAdminController@supprimerObjectifSpecifiqueFromBaseDeDonnees")
    ->name("supprimerObjectifSpecifiqueFromBaseDeDonnees");


    //ajout objectif spécifique et resultat attendu directement dans la base de données
    Route::post("/ajax/mettreEnSessionObjectifsSpecifiquesBDD",
    "Admin\RequeteAjaxAdminController@mettreEnSessionObjectifsSpecifiquesBDD")
    ->name("mettreEnSessionObjectifsSpecifiquesBDD");
    Route::post("/ajax/mettreEnSessionResultatsAttendusBDD",
    "Admin\RequeteAjaxAdminController@mettreEnSessionResultatsAttendusBDD")->name("mettreEnSessionResultatsAttendusBDD");
    Route::post("/ajax/effacerSessionObjectifsSpecifiques",
    "Admin\RequeteAjaxAdminController@effacerSessionObjectifsSpecifiques")->name("effacerSessionObjectifsSpecifiques");
    Route::post("/ajax/effacerSessionResultatsAttendus",
    "Admin\RequeteAjaxAdminController@effacerSessionResultatsAttendus")->name("effacerSessionResultatsAttendus");

    Route::get("/ajax/verifierSiObjectifsSpecifiquesEnregistres",
    "Admin\RequeteAjaxAdminController@verifierSiObjectifsSpecifiquesEnregistres")
    ->name("verifierSiObjectifsSpecifiquesEnregistres");
    Route::get("/ajax/verifierSiResultatsAttendusEnregistres",
    "Admin\RequeteAjaxAdminController@verifierSiResultatsAttendusEnregistres")
    ->name("verifierSiResultatsAttendusEnregistres");

    Route::post("/ajax/deleteObjectifSpecifiqueDialog",
    "Admin\RequeteAjaxAdminController@deleteObjectifSpecifiqueDialog")
    ->name("deleteObjectifSpecifiqueDialog");
    Route::post("/ajax/deleteResultatAttenduDialog",
    "Admin\RequeteAjaxAdminController@deleteResultatAttenduDialog")
    ->name("deleteResultatAttenduDialog");

    Route::post("/ajax/enregistrerObjectifsSpecifiquesProjet",
    "Admin\RequeteAjaxAdminController@enregistrerObjectifsSpecifiquesProjet")->name("enregistrerObjectifsSpecifiquesProjet");
    Route::post("/ajax/enregistrerResultatsAttendusProjet",
    "Admin\RequeteAjaxAdminController@enregistrerResultatsAttendusProjet")->name("enregistrerResultatsAttendusProjet");

    Route::post("/ajax/editerIntituleObjectif",
    "Admin\RequeteAjaxAdminController@editerIntituleObjectif")->name("editerIntituleObjectif");
    Route::post("/ajax/editerIntituleAction",
    "Admin\RequeteAjaxAdminController@editerIntituleAction")->name("editerIntituleAction");







    /**#####################################################################################
     *
     *
     *    LES ROUTES AJAX SUR REQUETEAJAX2CONTROLLER
     *
     * ####################################################################################*/

    Route::get("/ajax/getListObjectifSpecifiquesProjet",
    "Admin\RequeteAjaxAdmin2Controller@getListObjectifSpecifiquesProjet")
    ->name("getListObjectifSpecifiquesProjet");
    Route::get("/ajax/getListActionsObjectifSpecifique",
    "Admin\RequeteAjaxAdmin2Controller@getListActionsObjectifSpecifique")
    ->name("getListActionsObjectifSpecifique");
    Route::get("/ajax/verifierSiActivitesEnregistrees",
    "Admin\RequeteAjaxAdmin2Controller@verifierSiActivitesEnregistrees")
    ->name("verifierSiActivitesEnregistrees");
    Route::post("/ajax/effacerSessionActivites",
    "Admin\RequeteAjaxAdmin2Controller@effacerSessionActivites")
    ->name("effacerSessionActivites");
    Route::post("/ajax/mettreEnSessionActivite",
    "Admin\RequeteAjaxAdmin2Controller@mettreEnSessionActivite")
    ->name("mettreEnSessionActivite");
    Route::post("/ajax/deleteActiviteDialog",
    "Admin\RequeteAjaxAdmin2Controller@deleteActiviteDialog")
    ->name("deleteActiviteDialog");
    Route::post("/ajax/enregistrerActivitesAction",
    "Admin\RequeteAjaxAdmin2Controller@enregistrerActivitesAction")
    ->name("enregistrerActivitesAction");
    Route::post("/ajax/supprimerActiviteFromBaseDeDonnees",
    "Admin\RequeteAjaxAdmin2Controller@supprimerActiviteFromBaseDeDonnees")
    ->name("supprimerActiviteFromBaseDeDonnees");
    Route::post("/ajax/editerIntituleActivite","Admin\RequeteAjaxAdmin2Controller@editerIntituleActivite")
    ->name("editerIntituleActivite");



    /**##############################################################################################
     *
     *              GESTION DES REQUETES AJAX SUR TACHES
     *
     * ###############################################################################################*/

    Route::get("/ajax/getProjetListParAccordId","Admin\RequeteAjaxAdminTacheController@getProjetListParAccordId")
    ->name("getProjetListParAccordId");
    Route::get("/ajax/getListActionsObjectifSpecifiqueTache",
    "Admin\RequeteAjaxAdminTacheController@getListActionsObjectifSpecifiqueTache")
    ->name("getListActionsObjectifSpecifiqueTache");
    Route::get("/ajax/getListActivitesAction","Admin\RequeteAjaxAdminTacheController@getListActivitesAction")
    ->name("getListActivitesAction");
    Route::get("/ajax/getListTachesActivite",
    "Admin\RequeteAjaxAdminTacheController@getListTachesActivite")
    ->name("getListTachesActivite");
    Route::post("/ajax/mettreEnSessionActiviteSelectionnee",
    "Admin\RequeteAjaxAdminTacheController@mettreEnSessionActiviteSelectionnee")
    ->name("mettreEnSessionActiviteSelectionnee");
    Route::post("/ajax/supprimerTacheBaseDeDonnees","Admin\RequeteAjaxAdminTacheController@supprimerTacheBaseDeDonnees")
    ->name("supprimerTacheBaseDeDonnees");
    Route::post("/ajax/editerIntituleATache","Admin\RequeteAjaxAdminTacheController@editerIntituleATache")
    ->name("editerIntituleATache");
    Route::post("/ajax/modifierPourcentageExecutionTache",
    "Admin\RequeteAjaxAdminTacheController@modifierPourcentageExecutionTache")
    ->name("modifierPourcentageExecutionTache");



    /**##########################################################################
     *
     * AUTRES REQUETES SUR REQUETEAJAXADMIN3CONTROLLER
     *########################################################################## */
    Route::get("/ajax/getListPartenairesAccord","Admin\RequeteAjaxAdmin3Controller@getListPartenairesAccord")
    ->name("getListPartenairesAccord");



    // route plus
    Route::post("/ajax/deleteActivite","Admin\RequeteAjaxPlusController@softDeleteAciviteHP")->name("deleteActivite");
    Route::post("/ajax/deleteEtudiant","Admin\RequeteAjaxPlusController@softDeleteEtudiant")->name("deleteEtudiant");
    Route::post("/ajax/softDeleteEnseignant","Admin\RequeteAjaxPlusController@softDeleteEnseignant")
    ->name("softDeleteEnseignant");
    Route::post("/ajax/deleteParticipant","Admin\RequeteAjaxPlusController@softDeleteParticipant")->name("deleteParticipant");
    Route::post("/ajax/deleteNews","Admin\RequeteAjaxAdmin3Controller@deleteNews")->name("deleteNews");
    Route::post("/ajax/deleteBourse","Admin\RequeteAjaxAdmin3Controller@deleteBourse")->name("deleteBourse");


    Route::get("/ajax/getInfosTotalAccordsLineChartAccueil",
    "Admin\RequeteAjaxAdminController@getInfosTotalAccordsLineChartAccueil")
    ->name("getInfosTotalAccordsLineChartAccueil");


    /** ################################################################################################
     *  REQUETE AJAX SUR LES BESOINS DES UNIVERSITES
     * #################################################################################################*/

    Route::get("/ajax/getStructuresAffilieesDemandeurBesoin",
    "Admin\RequeteAjaxBesoinUniversiteController@getStructuresAffilieesDemandeurBesoin")
    ->name("getStructuresAffilieesDemandeurBesoin");



    /**  ##############################################################################################
     *
     * GESTION DES ENREGISTREMENTS, MODIFICATION ET SUPPRESSION DES ELEMENTS DE PARAMETRAGES
     *############################################################################################ */

    Route::match(["post","get"], "/ajax/create-or-update-etape-accord",
    "Admin\ParametrageStoreController@createOrUpdateEtapeAccord")
    ->name("createOrUpdateEtapeAccord");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-etape-accord",
    "Admin\ParametrageStoreController@activerDesactiverEtapeAccord")
    ->name("activerDesactiverEtapeAccord");
    Route::match(["post","get"], "/ajax/supprimer-etape-accord","Admin\ParametrageStoreController@supprimerEtapeAccord")
    ->name("supprimerEtapeAccord");

    Route::match(["post","get"], "/ajax/create-or-update-nature-accord",
    "Admin\NatureAccordController@createOrUpdateNatureAccord")
    ->name("createOrUpdateNatureAccord");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-nature-accord",
    "Admin\NatureAccordController@activerDesactiverNatureAccord")
    ->name("activerDesactiverNatureAccord");
    Route::match(["post","get"], "/ajax/supprimer-nature-accord","Admin\NatureAccordController@supprimerNatureAccord")
    ->name("supprimerNatureAccord");

    Route::match(["post","get"], "/ajax/create-or-update-obj-plan",
    "Admin\ObjectifPlanStrategiqueController@createOrUpdateObjectifPlanStrategique")
    ->name("createOrUpdateObjectifPlanStrategique");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-obj-plan",
    "Admin\ObjectifPlanStrategiqueController@activerDesactiverObjectifPlanStrategique")
    ->name("activerDesactiverObjectifPlanStrategique");
    Route::match(["post","get"], "/ajax/supprimer-obj-plan",
    "Admin\ObjectifPlanStrategiqueController@supprimerObjectifPlanStrategique")
    ->name("supprimerObjectifPlanStrategique");

    Route::match(["post","get"], "/ajax/create-or-update-organe-tutelle",
    "Admin\OrganeTutelleController@createOrUpdateOrganeTutelle")
    ->name("createOrUpdateOrganeTutelle");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-organe-tutelle",
    "Admin\OrganeTutelleController@activerDesactiverOrganeTutelle")
    ->name("activerDesactiverOrganeTutelle");
    Route::match(["post","get"], "/ajax/supprimer-organe-tutelle","Admin\OrganeTutelleController@supprimerOrganeTutelle")
    ->name("supprimerOrganeTutelle");

    Route::match(["post","get"], "/ajax/create-or-update-pilier","Admin\PilierController@createOrUpdatePilier")
    ->name("createOrUpdatePilier");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-pilier","Admin\PilierController@activerDesactiverPilier")
    ->name("activerDesactiverPilier");
    Route::match(["post","get"], "/ajax/supprimer-pilier","Admin\PilierController@supprimerPilier")->name("supprimerPilier");

    Route::match(["post","get"], "/ajax/create-or-update-axe","Admin\AxeController@createOrUpdateAxe")
    ->name("createOrUpdateAxe");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-axe","Admin\AxeController@activerDesactiverAxe")
    ->name("activerDesactiverAxe");
    Route::match(["post","get"], "/ajax/supprimer-axe","Admin\AxeController@supprimerAxe")
    ->name("supprimerAxe");

    Route::match(["post","get"], "/ajax/create-or-update-odd","Admin\ODDController@createOrUpdateOdd")
    ->name("createOrUpdateOdd");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-odd","Admin\ODDController@activerDesactiverOdd")
    ->name("activerDesactiverOdd");
    Route::match(["post","get"], "/ajax/supprimer-odd","Admin\ODDController@supprimerOdd")
    ->name("supprimerOdd");

    Route::match(["post","get"], "/ajax/create-or-update-pnd","Admin\PNDController@createOrUpdatePnd")
    ->name("createOrUpdatePnd");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-pnd","Admin\PNDController@activerDesactiverPnd")
    ->name("activerDesactiverPnd");
    Route::match(["post","get"], "/ajax/supprimer-pnd","Admin\PNDController@supprimerPnd")
    ->name("supprimerPnd");

    Route::match(["post","get"], "/ajax/create-or-update-secteur","Admin\SecteurActiviteController@createOrUpdateSecteur")
    ->name("createOrUpdateSecteur");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-secteur",
    "Admin\SecteurActiviteController@activerDesactiverSecteur")
    ->name("activerDesactiverSecteur");
    Route::match(["post","get"], "/ajax/supprimer-secteur","Admin\SecteurActiviteController@supprimerSecteur")
    ->name("supprimerSecteur");

    Route::match(["post","get"], "/ajax/create-or-update-type-besoin","Admin\TypeBesoinController@createOrUpdateTypeBesoin")
    ->name("createOrUpdateTypeBesoin");
    Route::match(["post","get"], "/ajax/activer-or-desactiver-type-besoin",
    "Admin\TypeBesoinController@activerDesactiverTypeBesoin")
    ->name("activerDesactiverTypeBesoin");
    Route::match(["post","get"], "/ajax/supprimer-type-besoin","Admin\TypeBesoinController@supprimerTypeBesoin")
    ->name("supprimerTypeBesoin");

    /**##############################################################################################
     *
     *              GESTION DES REQUETES AJAX SUR BESOINS DES UNIVERSITES
     *
     * ###############################################################################################*/
    Route::post("/ajax/Partenaireparregion",
    "Admin\RequeteAjaxAdminBesoinsUnivController@getlistpartenairepotregion")
    ->name("getlistpartenairepotregion");
    Route::post("/ajax/mettreSessionPartenairePotentiel",
    "Admin\RequeteAjaxAdminBesoinsUnivController@mettreSessionPartenairePotentiel")
    ->name("mettreSessionPartenairePotentiel");
    Route::post("/ajax/mettreSessionListBesoin",
    "Admin\RequeteAjaxAdminBesoinsUnivController@mettreSessionListBesoin")
    ->name("mettreSessionListBesoin");
    Route::post("/ajax/supprimerPartenairePotentiel",
    "Admin\RequeteAjaxAdminBesoinsUnivController@supprimerPartenairePotentiel")
    ->name("supprimerPartenairePotentiel");
    Route::get("/ajax/getListPartenairesPotentielsOL",
    "Admin\RequeteAjaxAdminBesoinsUnivController@getListPartenairesPotentielsOL")
    ->name("getListPartenairesPotentielsOL");
    Route::get("/ajax/getListBesoinOL","Admin\RequeteAjaxAdminBesoinsUnivController@getListBesoinOL")
    ->name("getListBesoinOL");



    Route::resources(

        [
            "partenaire"=>"Admin\PartenaireController",
            "structure-partenaire"=>"Admin\StructureAffilieePartenaireController",
            "activitehorsprojet"=>"Admin\ActiviteHorsProjetController",
            "accord-cooperation"=>"Admin\AccordCooperationController",
            "accord-cadre"=>"Admin\AccordCadreController",
            "projet"=>"Admin\ProjetController",
            "news"=>"Admin\ActualiteController",
            "bourse"=>"Admin\BourseController",
            "objectif-specifique"=>"Admin\ObjectifSepcifiqueController",
            "actions"=>"Admin\ActionProjetController",
            "activites"=>"Admin\ActiviteActionProjetController",
            "taches-activites"=>"Admin\TacheActiviteController",


            "participant"=>"Admin\ParticipantsController",
            "etudiant"=>"Admin\EtudiantsInternationauxController",
            "enseignant"=>"Admin\EnseignantsInternationauxController",
            "besoinUniv"=>"Admin\BesoinUniversiteController",
            "besoin"=>"Admin\BesoinController"
            ]
    );


    /**#####################################################
     * GESTION DES UTILISATEURS AVEC LES DROITS
     *##################################################### */
    Route::get("/parametrages/gerer-droits-utilisateur",
    "Admin\GererUtilisateurController@index")->name("index_gerer_utilisateur");
    Route::match(["get","post"],"/parametrages/gerer-utilisateur/create-user-role",
    "Admin\GererUtilisateurController@createUserRightsForm")->name("createUserRightsForm");
    Route::match(["get","post"],"/parametrages/gerer-utilisateur/save-rights",
    "Admin\GererUtilisateurController@sauvegarderDroitsUtilisateur")->name("sauvegarderDroitsUtilisateur");
    Route::match(["get","post"],"/parametrages/gerer-utilisateur/mettre-en-session-droit-clique",
    "Admin\GererUtilisateurController@mettreEnSessionDroitClique")->name("mettreEnSessionDroitClique");
    Route::match(["get","post"],"/parametrages/gerer-utilisateur/detruire-session-droits",
    "Admin\GererUtilisateurController@reinitialiserDroits")->name("reinitialiserDroits");
    Route::get("/parametrages/gerer-utilisateur","Admin\GererUtilisateurController@listUtilisateur")->name("listUtilisateur");
    Route::post("/ajax/parametrages/attribuer-droit","Admin\GererUtilisateurController@attribuerDroitUtilisateur")
    ->name("attribuerDroitUtilisateur");
    Route::post("/ajax/parametrages/retirer-role","Admin\GererUtilisateurController@retirerRoleUtilisateur")
    ->name("retirerRoleUtilisateur");
    Route::post("/ajax/parametrages/modifier-nom","Admin\GererUtilisateurController@modifierNomUtilisateur")
    ->name("modifierNomUtilisateur");
    Route::post("/ajax/parametrages/activer-desactiver-compte",
    "Admin\GererUtilisateurController@desactiverOuActiverCompteUtilisateur")
    ->name("desactiverOuActiverCompteUtilisateur");
    Route::post("/ajax/parametrages/supprimer-compte","Admin\GererUtilisateurController@supprimerCompteUtilisateur")
    ->name("supprimerCompteUtilisateur");

    Route::post("/ajax/type-besoin/create","Admin\TypeBesoinController@sauvegarderTypeBesoinsParDefaut")
    ->name("sauvegarderTypeBesoinsParDefaut");



    /**
     * Paramétrage : Niveau Général
     */
    Route::get("/parametrages/list-pays","Admin\ParametrageController@getListPays")->name("getListPays");
    Route::get("/parametrages/list-departements","Admin\ParametrageController@getListDepartement")
    ->name("getListDepartement");
    Route::get("/parametrages/list-communes","Admin\ParametrageController@getListCommunes")
    ->name("getListCommunes");
    Route::get("/parametrages/list-arrondissements","Admin\ParametrageController@getListArrondissemnts")
    ->name("getListArrondissemnts");
    Route::get("/parametrages/list-villages","Admin\ParametrageController@getListVillages")->name("getListVillages");
    Route::get("/parametrages/list-etapes-accords","Admin\ParametrageController@getListEtapeAccord")
    ->name("getListEtapeAccord");
    Route::get("/parametrages/list-nature-accords","Admin\ParametrageController@getListNatureAccord")
    ->name("getListNatureAccord");
    Route::get("/parametrages/list-objectif-plan-strategique","Admin\ParametrageController@getListObjectifPlanStrategique")
    ->name("getListObjectifPlanStrategique");
    Route::get("/parametrages/list-organes-tutelle","Admin\ParametrageController@getListOrganesTutelle")
    ->name("getListOrganesTutelle");
    Route::get("/parametrages/list-piliers","Admin\ParametrageController@getListPiliers")->name("getListPiliers");
    Route::get("/parametrages/list-axes","Admin\ParametrageController@getListAxes")->name("getListAxes");
    Route::get("/parametrages/list-odd","Admin\ParametrageController@getListODD")->name("getListODD");
    Route::get("/parametrages/list-pnd","Admin\ParametrageController@getListPND")->name("getListPND");
    Route::get("/parametrages/list-secteur-activite","Admin\ParametrageController@getListSecteurActivite")
    ->name("getListSecteurActivite");
    Route::get("/parametrages/list-type-besoin","Admin\ParametrageController@getListTypeBesoins")->name("getListTypeBesoins");

    /**#############################################################################
     * ROUTE POUR LES STATISTIQUES
    ###############################################################################*/

    Route::get("/accord-cooperation/{id_accord}/detail-projets","Admin\DetailInfoAccordController@detailListProjetsAccords")
    ->name("detailListProjetsAccords");
    Route::get("/detail-objectifs-specifiques","Admin\DetailInfoAccordController@detailObjectifsSpecifiquesProjetAccord")
    ->name("detailObjectifsSpecifiquesProjetAccord");
    Route::get("/detail-actions","Admin\DetailInfoAccordController@detailActionsObjectifSpecifiqueProjetAccord")
    ->name("detailActionsObjectifSpecifiqueProjetAccord");
    Route::get("/detail-activites","Admin\DetailInfoAccordController@detailActivitesActionsObjectifSpecifiqueProjetAccord")
    ->name("detailActivitesActionsObjectifSpecifiqueProjetAccord");
    Route::get("/detail-taches","Admin\DetailInfoAccordController@detailTachesActivitesActionsObjectifSpecifiqueProjetAccord")
    ->name("detailTachesActivitesActionsObjectifSpecifiqueProjetAccord");
    
    
    Route::get("/accords-operationnels","Admin\ProjetAccordOperationnelController@index")
    ->name("projets_accords_operationnels");


    Route::get("interrogation-accord","Admin\InterrogationAccordController@index")->name("interrogation-accord.index");


    Route::get("/ajax/getPartenairesAccordCadre",
    "Admin\RequeteAjaxAccordCadreController@getListePartenairesMultilateralOrPays")
    ->name("getListePartenairesMultilateralOrPays");
    Route::post("/ajax/supprimerAccordCadre","Admin\RequeteAjaxAccordCadreController@supprimerAccordCadre")
    ->name("supprimerAccordCadre");

    Route::get("/ajax/getElementsCriteriaForPartenaireAndRegion",
    "Admin\RequeteAjaxInterrogationAccordController@getElementsCriteriaForPartenaireAndRegion")
    ->name("getElementsCriteriaForPartenaireAndRegion");


    Route::get("/ajax/rechercherAccordByCriteria",
    "Admin\InterrogationAccordController@rechercherAccordByCriteria")->name("rechercherAccordByCriteria");

    Route::post("/ajax/mettreEnSessionTypeAccordChoisi",
    "Admin\RequeteAjaxInterrogationAccordController@mettreEnSessionTypeAccordChoisi")
    ->name("mettreEnSessionTypeAccordChoisi");
    
    Route::get("/ajax/getInformationsStatistiquesBar",
    "Admin\RequeteAjaxInterrogationAccordController@getInformationsStatistiquesBar")
    ->name("getInformationsStatistiquesBar");
    Route::get("/ajax/getInformationsStatistiquesPie",
    "Admin\RequeteAjaxInterrogationAccordController@getInformationsStatistiquesPie")
    ->name("getInformationsStatistiquesPie");
    Route::get("/ajax/getInformationsStatistiquesLine",
    "Admin\RequeteAjaxInterrogationAccordController@getInformationsStatistiquesLine")
    ->name("getInformationsStatistiquesLine");
});




/**
 * GESTION DES PDF ET DES ETATS
 */

Route::get("/admin/pdf-test","Admin\GenerateurPDFController@genererPDFTest")->name("genererPDFTest");
Route::get("/admin/genererPDFAccord","Admin\GenerateurPDFController@genererPDFAccord")->name("genererPDFAccord");
Route::get("/admin/genererPDFProjet","Admin\GenerateurPDFController@genererPDFProjet")->name("genererPDFProjet");

Route::get("/admin/inserer-pays","Admin\MigrationDataDCUSController@insererPays")->name("insererPays");
Route::get("/admin/inserer-partenaire","Admin\MigrationDataDCUSController@insererPartenaire")->name("insererPartenaire");
Route::get("/admin/inserer-partenaire3","Admin\MigrationDataDCUSController@insererPartenaireVersion3")
->name("insererPartenaireVersion3");
Route::get("/admin/inserer-etablissement","Admin\MigrationDataDCUSController@insererEtablissementCSV")
->name("insererEtablissementCSV");
Route::get("/admin/inserer-accord","Admin\MigrationDataDCUSController@InsererAccordCooperationCSV")
->name("InsererAccordCooperationCSV");


/**
 * Insertion des communes, arrondissements et villages
 */

Route::get("/admin/inserer-communes","Admin\MigrationLocalitesBeninController@insererCommune")->name("insererCommune");
Route::get("/admin/inserer-arrondissements","Admin\MigrationLocalitesBeninController@insererArrondissements")
->name("insererArrondissements");
Route::get("/admin/inserer-pays-ou-update-gps","Admin\MigrationLocalitesBeninController@updatePaysWithCoordonneesGPS")
->name("updatePaysWithCoordonneesGPS");


/**
 * Rechercher partenaire
 */

 Route::get("/admin/rechercher-partenaire","Admin\RechercherPartenaireController@rechercherPartenaire")
 ->name("rechercherPartenaire");
 Route::get("/admin/recueil-accord","Admin\RecueilAccordController@recueilAccord")
 ->name("recueilAccord");
 Route::get("/admin/recueil-accord/imprimer-accord-cadre","Admin\RecueilAccordController@imprimerRecueilAccordCadre")
 ->name("imprimerRecueilAccordCadre");


 /**
  * Mettre à jour la table Pays
  */
 Route::get("/admin/mettre-a-jour-pays","Admin\MigrationLocalitesBeninController@MettreAjourTablePays")
 ->name("MettreAjourTablePays");
 Route::get("/admin/ajax/creation-compte","Admin\RequeteAjaxCreationCompteController@getListStructuresAffiliees")
 ->name("getListStructuresAffiliees");

 Route::get("/admin/contact-message","Admin\ContactMessageController@index")->name("ContactMessageController");


 require __DIR__."/routes_supplementaires.php";
