<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Referentiels\NatureAccordRequest;
use App\Models\NatureAccord;
use App\Services\ReferentielService;
use Illuminate\Http\Request;

class NatureAccordController extends Controller
{
    public function __construct(private ReferentielService $service)
    {
    }

    public function createOrUpdateNatureAccord(NatureAccordRequest $request)
    {
        $this->service->createOrUpdate(new NatureAccord, $request->input('id'), $request->validated());

        return response()->json(['code_erreur' => 0, 'message' => '']);
    }

    public function activerDesactiverNatureAccord(Request $request)
    {
        $nature = NatureAccord::find($request->input('id'));

        if (! $nature || ! $request->user() || ! $request->user()->can('update', $nature)) {
            return response()->json(['code_erreur' => 1]);
        }

        $this->service->toggleActive($nature);

        return response()->json(['code_erreur' => 0]);
    }

    public function supprimerNatureAccord(Request $request)
    {
        $nature = NatureAccord::find($request->input('id'));

        if (! $nature || ! $request->user() || ! $request->user()->can('delete', $nature)) {
            return response()->json(['code_erreur' => 1]);
        }

        $this->service->delete($nature);

        return response()->json(['code_erreur' => 0]);
    }
}
