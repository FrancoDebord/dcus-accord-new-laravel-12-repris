<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnregistrerAccordCadreRequest extends FormRequest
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
            "date_signature"=>"date|required",
            "resume_accord_cadre"=>"string|nullable",
            "objectif_accord_cadre"=>"string|nullable",
            "identifiant_partie"=>"numeric|required",
            "type_partie"=>"in:pays,institution|required",
            "document"=>"required",
        ];
    }
}
