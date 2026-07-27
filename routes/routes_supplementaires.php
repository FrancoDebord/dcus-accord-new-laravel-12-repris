<?php

use Illuminate\Support\Facades\Route;

/**
 * Module 7 (Dashboard admin) : 4 routes retirées d'ici.
 * - effacerToutLeFormulaire / effacerToutLeFormulaireAccordCooperation : pointaient vers des
 *   méthodes déjà supprimées de ProjetController/AccordCooperationController aux modules 3 et 4
 *   (mécanisme de staging en session éliminé) -- routes mortes qui auraient 500 au moindre appel.
 * - enregistrerPartenaireBeninoisDansTableIntermediaire / modifierTypePartenaireDansTableAccordCooperationRelationship :
 *   scripts de backfill ponctuels de l'ancien schéma (table accord_cooperation_partenaire_relationships),
 *   totalement supersédés par l'ETL de l'Étape 7 -- retirés avec les méthodes correspondantes.
 */
Route::get("admin/ajax/get-list-partenaires-beninois-plus-accords","Admin\RequeteAjaxAdminMapController@getPartenairesBeninois")->name("getPartenairesBeninois");

Route::get("admin/ajax/get-accords-entre-deux-partenaires","Admin\RequeteAjaxSupplementAdminController@getAccordsEntreDeuxPartenaires")->name("getAccordsEntreDeuxPartenaires");
Route::get("admin/ajax/get-accords-un-seul-partenaire","Admin\RequeteAjaxSupplementAdminController@getAccordsUnSeulPartenaire")->name("getAccordsUnSeulPartenaire");
