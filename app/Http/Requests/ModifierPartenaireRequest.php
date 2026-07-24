<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ModifierPartenaireRequest extends FormRequest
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
            "sigle"=>"string|nullable",
            "tel"=>"string|nullable",
            "email"=>"string|nullable",
            "statut"=>"string|nullable",
            "partenaire_parent"=>"integer|nullable|exists:partenaires,id",
            "categorie_partenaire"=>"string|required|max:255",
            "pays_id"=>"string|nullable|exists:pays,id",
            "bp"=>"string|nullable",
            "breve_presentation"=>"string|nullable",
            "latitude_partenaire"=>"numeric|nullable",
            "longitude_partenaire"=>"numeric|nullable",
            "type_partenaire"=>"string|nullable|exists:types_partenaires,intitule",
        ];
       
    }
}
