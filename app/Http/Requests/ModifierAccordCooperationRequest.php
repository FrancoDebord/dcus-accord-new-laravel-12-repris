<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ModifierAccordCooperationRequest extends FormRequest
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
            "intitule"=>"string|required",
            "reference_accord"=>"string|required",
		   "slug"=>"string|required",
            "reference_accord"=>"string|nullable",
            "resume_accord"=>"string|nullable",
            "description_complete_accord"=>"string|nullable",
            "partenaire_beninois_id"=>"numeric|required|exists:partenaires,id",
            "nature_accord"=>"string|required",
            "domaine"=>"required",
            "duree_accord_annee"=>"integer|nullable",
            "document"=>"nullable",
            "reference_accord_cadre"=>"integer|exists:accord_cooperations,id|nullable",
            "date_premiere_signature_accord"=>"required|date",

        ];
    }
}
