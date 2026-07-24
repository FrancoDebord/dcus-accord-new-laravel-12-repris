<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Referentiels\ArrimageOddRequest;
use App\Models\ArrimageOdd;
use App\Services\ReferentielService;
use Illuminate\Http\Request;

class ODDController extends Controller
{
    public function __construct(private ReferentielService $service)
    {
    }

    public function createOrUpdateOdd(ArrimageOddRequest $request)
    {
        $this->service->createOrUpdate(new ArrimageOdd, $request->input('id'), $request->validated());

        return response()->json(['code_erreur' => 0, 'message' => '']);
    }

    public function activerDesactiverOdd(Request $request)
    {
        $odd = ArrimageOdd::find($request->input('id'));

        if (! $odd || ! $request->user() || ! $request->user()->can('update', $odd)) {
            return response()->json(['code_erreur' => 1]);
        }

        $this->service->toggleActive($odd);

        return response()->json(['code_erreur' => 0]);
    }

    public function supprimerOdd(Request $request)
    {
        $odd = ArrimageOdd::find($request->input('id'));

        if (! $odd || ! $request->user() || ! $request->user()->can('delete', $odd)) {
            return response()->json(['code_erreur' => 1]);
        }

        $this->service->delete($odd);

        return response()->json(['code_erreur' => 0]);
    }
}
