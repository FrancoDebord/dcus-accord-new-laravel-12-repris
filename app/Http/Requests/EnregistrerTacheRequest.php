<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnregistrerTacheRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "activite_obj_spec_id"=>"numeric|required|exists:activite_relatives_actions,id",
            "intitule"=>"string|required",
            "cout"=>"numeric|nullable",
            "date_debut"=>"date|nullable",
            "date_fin"=>"date|nullable|after_or_equal:date_debut",
            "source_financement"=>"string|required",
            "structure_responsable"=>"numeric|required|exists:organe_tutelles,id",
            "structure_associee"=>"numeric|required|exists:organe_tutelles,id",
            "mode_passation"=>"string|required",
            "etat_execution"=>"string|required",
            "pourcentage_execution"=>"numeric|nullable",
            "observation"=>"string|nullable",
        ];
    }
}
