<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Referentiels\ObjectifPlanStrategiqueRequest;
use App\Models\ObjectifPlanStrategiqueStructure;
use App\Services\ReferentielService;
use Illuminate\Http\Request;

class ObjectifPlanStrategiqueController extends Controller
{
    public function __construct(private ReferentielService $service)
    {
    }

    public function createOrUpdateObjectifPlanStrategique(ObjectifPlanStrategiqueRequest $request)
    {
        $this->service->createOrUpdate(new ObjectifPlanStrategiqueStructure, $request->input('id'), $request->validated());

        return response()->json(['code_erreur' => 0, 'message' => '']);
    }

    public function activerDesactiverObjectifPlanStrategique(Request $request)
    {
        $objectif = ObjectifPlanStrategiqueStructure::find($request->input('id'));

        if (! $objectif || ! $request->user() || ! $request->user()->can('update', $objectif)) {
            return response()->json(['code_erreur' => 1]);
        }

        $this->service->toggleActive($objectif);

        return response()->json(['code_erreur' => 0]);
    }

    public function supprimerObjectifPlanStrategique(Request $request)
    {
        $objectif = ObjectifPlanStrategiqueStructure::find($request->input('id'));

        if (! $objectif || ! $request->user() || ! $request->user()->can('delete', $objectif)) {
            return response()->json(['code_erreur' => 1]);
        }

        $this->service->delete($objectif);

        return response()->json(['code_erreur' => 0]);
    }
}
