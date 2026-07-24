<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Referentiels\ArrimagePndRequest;
use App\Models\ArrimagePnd;
use App\Services\ReferentielService;
use Illuminate\Http\Request;

class PNDController extends Controller
{
    public function __construct(private ReferentielService $service)
    {
    }

    public function createOrUpdatePnd(ArrimagePndRequest $request)
    {
        $this->service->createOrUpdate(new ArrimagePnd, $request->input('id'), $request->validated());

        return response()->json(['code_erreur' => 0, 'message' => '']);
    }

    public function activerDesactiverPnd(Request $request)
    {
        $pnd = ArrimagePnd::find($request->input('id'));

        if (! $pnd || ! $request->user() || ! $request->user()->can('update', $pnd)) {
            return response()->json(['code_erreur' => 1]);
        }

        $this->service->toggleActive($pnd);

        return response()->json(['code_erreur' => 0]);
    }

    public function supprimerPnd(Request $request)
    {
        $pnd = ArrimagePnd::find($request->input('id'));

        if (! $pnd || ! $request->user() || ! $request->user()->can('delete', $pnd)) {
            return response()->json(['code_erreur' => 1]);
        }

        $this->service->delete($pnd);

        return response()->json(['code_erreur' => 0]);
    }
}
