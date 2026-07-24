<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnregistrerActiviteHPRequest extends FormRequest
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
            "accord_cooperation_id"=>"numeric|required",
            "intitule_activite"=>"string|required|unique:activites_hors_projets,intitule_activite",
            "objectif_activite"=>"string|required",
            "lieu_activite"=>"string|required",
            "communication"=>"string|required",
            "resultats"=>"string|required",
            "montant"=>"numeric|required",
            "budget_financement"=>"numeric|required",
            "date_activite"=>"string|required",
            "preside_par"=>"numeric|required",
            "participants"=>"array|required",
            "fichier_rapport"=>"string|required",

        ];
    }
}
