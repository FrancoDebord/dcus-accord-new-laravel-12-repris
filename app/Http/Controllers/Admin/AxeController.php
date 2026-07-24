<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Referentiels\AxeRequest;
use App\Models\Axe;
use App\Services\ReferentielService;
use Illuminate\Http\Request;

class AxeController extends Controller
{
    public function __construct(private ReferentielService $service)
    {
    }

    public function createOrUpdateAxe(AxeRequest $request)
    {
        $this->service->createOrUpdate(new Axe, $request->input('id'), $request->validated());

        return response()->json(['code_erreur' => 0, 'message' => '']);
    }

    /**
     * Conserve le contrat JSON existant (code_erreur, pas de 404) : les vues
     * Blade/JS ne sont pas encore migrées (hors périmètre de ce module).
     */
    public function activerDesactiverAxe(Request $request)
    {
        $axe = Axe::find($request->input('id'));

        if (! $axe || ! $request->user() || ! $request->user()->can('update', $axe)) {
            return response()->json(['code_erreur' => 1]);
        }

        $this->service->toggleActive($axe);

        return response()->json(['code_erreur' => 0]);
    }

    public function supprimerAxe(Request $request)
    {
        $axe = Axe::find($request->input('id'));

        if (! $axe || ! $request->user() || ! $request->user()->can('delete', $axe)) {
            return response()->json(['code_erreur' => 1]);
        }

        $this->service->delete($axe);

        return response()->json(['code_erreur' => 0]);
    }
}
