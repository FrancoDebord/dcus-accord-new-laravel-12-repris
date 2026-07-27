<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accord;
use App\Models\Partenaire;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class RequeteAjaxSupplementAdminController extends Controller
{
    /**
     * javascript_supplementaire.js lit chaque accord via les noms de champs legacy
     * (date_premiere_signature_accord, nature_accord, document) -- remis en forme ici pour ne
     * modifier ni le contrat JSON ni le JS.
     */
    private function formatAccordsPourJs(Collection $accords): Collection
    {
        return $accords->load('natures')->map(fn (Accord $accord) => [
            'intitule' => $accord->intitule,
            'date_premiere_signature_accord' => optional($accord->date_premiere_signature ?? $accord->date_signature)->toDateString(),
            'nature_accord' => $accord->natures->pluck('intitule_nature')->implode(', '),
            'document' => $accord->document_url,
        ]);
    }

    function getAccordsEntreDeuxPartenaires(Request $request)
    {
        try {
            $partenaire_principal_id = $request->partenaire_principal_id;
            $partenaire_secondaire_id = $request->partenaire_secondaire_id;

            $partenaire_1 = Partenaire::findOrFail($partenaire_principal_id);
            $partenaire_2 = Partenaire::findOrFail($partenaire_secondaire_id);

            $accords = $partenaire_1->accordsAvecPartenaire($partenaire_secondaire_id)->get();

            return response()->json([
                'code_erreur' => 0,
                'accords' => $this->formatAccordsPourJs($accords),
                'partenaire_1' => $partenaire_1,
                'partenaire_2' => $partenaire_2,
                'path_to_doc' => asset(''),
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'code_erreur' => 1,
                'message' => 'Une exception a été levée lors de la requête : '.$th->getMessage(),
            ]);
        }
    }

    function getAccordsUnSeulPartenaire(Request $request)
    {
        try {
            $partenaire_principal_id = $request->partenaire_principal_id;

            $partenaire_1 = Partenaire::findOrFail($partenaire_principal_id);

            $accords = $partenaire_1->accords;

            return response()->json([
                'code_erreur' => 0,
                'accords' => $this->formatAccordsPourJs($accords),
                'partenaire_1' => $partenaire_1,
                'path_to_doc' => asset(''),
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'code_erreur' => 1,
                'message' => 'Une exception a été levée lors de la requête : '.$th->getMessage(),
            ]);
        }
    }
}
