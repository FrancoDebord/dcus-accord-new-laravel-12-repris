<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Referentiels\PilierRequest;
use App\Models\Pilier;
use App\Services\ReferentielService;
use Illuminate\Http\Request;

class PilierController extends Controller
{
    public function __construct(private ReferentielService $service)
    {
    }

    public function createOrUpdatePilier(PilierRequest $request)
    {
        $this->service->createOrUpdate(new Pilier, $request->input('id'), $request->validated());

        return response()->json(['code_erreur' => 0, 'message' => '']);
    }

    public function activerDesactiverPilier(Request $request)
    {
        $pilier = Pilier::find($request->input('id'));

        if (! $pilier || ! $request->user() || ! $request->user()->can('update', $pilier)) {
            return response()->json(['code_erreur' => 1]);
        }

        $this->service->toggleActive($pilier);

        return response()->json(['code_erreur' => 0]);
    }

    public function supprimerPilier(Request $request)
    {
        $pilier = Pilier::find($request->input('id'));

        if (! $pilier || ! $request->user() || ! $request->user()->can('delete', $pilier)) {
            return response()->json(['code_erreur' => 1]);
        }

        $this->service->delete($pilier);

        return response()->json(['code_erreur' => 0]);
    }
}
