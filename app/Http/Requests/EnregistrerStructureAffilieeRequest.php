<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnregistrerStructureAffilieeRequest extends FormRequest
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
            "nom_structure"=>"string|required",
            "sigle"=>"string|required",
            "tel"=>"string|nullable",
            "email"=>"string|nullable",
            "agree"=>"string|required|in:oui,non",
            "partenaire_id"=>"numeric|required|exists:partenaires,id",
            "bp"=>"string|nullable",
            "breve_presentation"=>"string|nullable",
        ];
    }
}
