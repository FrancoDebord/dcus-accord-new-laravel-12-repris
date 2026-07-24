<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Referentiels\OrganeTutelleRequest;
use App\Models\OrganeTutelle;
use App\Services\ReferentielService;
use Illuminate\Http\Request;

class OrganeTutelleController extends Controller
{
    public function __construct(private ReferentielService $service)
    {
    }

    public function createOrUpdateOrganeTutelle(OrganeTutelleRequest $request)
    {
        $this->service->createOrUpdate(new OrganeTutelle, $request->input('id'), $request->validated());

        return response()->json(['code_erreur' => 0, 'message' => '']);
    }

    public function activerDesactiverOrganeTutelle(Request $request)
    {
        $organe = OrganeTutelle::find($request->input('id'));

        if (! $organe || ! $request->user() || ! $request->user()->can('update', $organe)) {
            return response()->json(['code_erreur' => 1]);
        }

        $this->service->toggleActive($organe);

        return response()->json(['code_erreur' => 0]);
    }

    public function supprimerOrganeTutelle(Request $request)
    {
        $organe = OrganeTutelle::find($request->input('id'));

        if (! $organe || ! $request->user() || ! $request->user()->can('delete', $organe)) {
            return response()->json(['code_erreur' => 1]);
        }

        $this->service->delete($organe);

        return response()->json(['code_erreur' => 0]);
    }
}
