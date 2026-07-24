<?php 

use Illuminate\Support\Facades\Route;


Route::get("projet-erase/erase-forms-create","Admin\ProjetController@effacerToutLeFormulaire")->name("effacerToutLeFormulaire");
Route::get("accord-cooperation-reset/erase-forms-create","Admin\AccordCooperationController@effacerToutLeFormulaireAccordCooperation")->name("effacerToutLeFormulaireAccordCooperation");
Route::get("admin/ajax/get-list-partenaires-beninois-plus-accords","Admin\RequeteAjaxAdminMapController@getPartenairesBeninois")->name("getPartenairesBeninois");
Route::get("admin/ajax/updates-partenaires-table-accord","Admin\RequeteAjaxAdminMapController@enregistrerPartenaireBeninoisDansTableIntermediaire")->name("enregistrerPartenaireBeninoisDansTableIntermediaire");
Route::get("admin/ajax/updates-type-partenaires-table-accord-important","Admin\RequeteAjaxAdminMapController@modifierTypePartenaireDansTableAccordCooperationRelationship")->name("modifierTypePartenaireDansTableAccordCooperationRelationship");


Route::get("admin/ajax/get-accords-entre-deux-partenaires","Admin\RequeteAjaxSupplementAdminController@getAccordsEntreDeuxPartenaires")->name("getAccordsEntreDeuxPartenaires");
Route::get("admin/ajax/get-accords-un-seul-partenaire","Admin\RequeteAjaxSupplementAdminController@getAccordsUnSeulPartenaire")->name("getAccordsUnSeulPartenaire");