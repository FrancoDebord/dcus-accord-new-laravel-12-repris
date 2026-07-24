<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ModifierEnseignantInternationauxRequest extends FormRequest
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
            "nom"=>"string|required",
            "prenom"=>"string|required",
            "date_naissance"=>"date|required",
            "sexe"=>"string|required|in:M,F",
            "email"=>"string|required",
            "telephone"=>"string|required",
            "lieu_naissance"=>"string|required",
            "ecole_id"=>"string|required|exists:structure_affiliee_partenaires,id",
            "pays_id"=>"string|required|exists:pays,id",
        ];
    }
}
