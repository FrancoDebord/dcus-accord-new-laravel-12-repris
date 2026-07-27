<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CategorieInstitution;
use App\Http\Controllers\Controller;
use App\Models\Partenaire;
use Illuminate\Http\Request;

class RequeteAjaxAdminMapController extends Controller
{
    function getPartenairesBeninois(Request $request)
    {
        $all_partenaires_beninois = Partenaire::with('accords')
            ->whereIn('categorie_institution', [CategorieInstitution::UniversitePubliqueBeninoise, CategorieInstitution::Epes])
            ->whereHas('accords')
            ->get();

        return response()->json(compact('all_partenaires_beninois'));
    }
}
