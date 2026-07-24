<?php 

use Illuminate\Support\Facades\Route;


Route::get("projet-erase/erase-forms-create","ProjetController@effacerToutLeFormulaire")->name("effacerToutLeFormulaire");
Route::get("accord-cooperation-reset/erase-forms-create","AccordCooperationController@effacerToutLeFormulaireAccordCooperation")->name("effacerToutLeFormulaireAccordCooperation");
Route::get("admin/ajax/get-list-partenaires-beninois-plus-accords","RequeteAjaxAdminMapController@getPartenairesBeninois")->name("getPartenairesBeninois");
Route::get("admin/ajax/updates-partenaires-table-accord","RequeteAjaxAdminMapController@enregistrerPartenaireBeninoisDansTableIntermediaire")->name("enregistrerPartenaireBeninoisDansTableIntermediaire");
Route::get("admin/ajax/updates-type-partenaires-table-accord-important","RequeteAjaxAdminMapController@modifierTypePartenaireDansTableAccordCooperationRelationship")->name("modifierTypePartenaireDansTableAccordCooperationRelationship");


Route::get("admin/ajax/get-accords-entre-deux-partenaires","RequeteAjaxSupplementAdminController@getAccordsEntreDeuxPartenaires")->name("getAccordsEntreDeuxPartenaires");
Route::get("admin/ajax/get-accords-un-seul-partenaire","RequeteAjaxSupplementAdminController@getAccordsUnSeulPartenaire")->name("getAccordsUnSeulPartenaire");