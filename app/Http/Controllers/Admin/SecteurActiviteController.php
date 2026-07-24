<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Referentiels\SecteurActiviteRequest;
use App\Models\SecteurActiviteProjet;
use App\Services\ReferentielService;
use Illuminate\Http\Request;

class SecteurActiviteController extends Controller
{
    public function __construct(private ReferentielService $service)
    {
    }

    public function createOrUpdateSecteur(SecteurActiviteRequest $request)
    {
        $this->service->createOrUpdate(new SecteurActiviteProjet, $request->input('id'), $request->validated());

        return response()->json(['code_erreur' => 0, 'message' => '']);
    }

    public function activerDesactiverSecteur(Request $request)
    {
        $secteur = SecteurActiviteProjet::find($request->input('id'));

        if (! $secteur || ! $request->user() || ! $request->user()->can('update', $secteur)) {
            return response()->json(['code_erreur' => 1]);
        }

        $this->service->toggleActive($secteur);

        return response()->json(['code_erreur' => 0]);
    }

    public function supprimerSecteur(Request $request)
    {
        $secteur = SecteurActiviteProjet::find($request->input('id'));

        if (! $secteur || ! $request->user() || ! $request->user()->can('delete', $secteur)) {
            return response()->json(['code_erreur' => 1]);
        }

        $this->service->delete($secteur);

        return response()->json(['code_erreur' => 0]);
    }
}
