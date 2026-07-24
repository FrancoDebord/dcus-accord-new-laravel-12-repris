<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnregistrerProjetRequest extends FormRequest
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
            
            "intitule_projet"=>"string|required",
            "reference_projet"=>"string|nullable",
            "nature_projet"=>"string|in:Académique,Recherche|nullable",
            "pilier_id"=>"numeric|exists:piliers,id|nullable",
            "axe_id"=>"numeric|exists:axes,id|nullable",
            "secteur_activite_projet_id"=>"numeric|exists:secteur_activite_projets,id|nullable",
            "organe_tutelle_id"=>"numeric|exists:organe_tutelles,id|nullable",
            "accord_cooperation_id"=>"numeric|exists:accord_cooperations,id|required",
            "arrimage_odd_id"=>"numeric|exists:arrimage_odds,id|nullable",
            "arrimage_pnd_id"=>"numeric|exists:arrimage_pnds,id|nullable",
            "objectif_plan_strategique_structure_id"=>"numeric|exists:objectif_plan_strategique_structures,id|nullable",
            "objectif_global"=>"string|nullable",
            "description_projet"=>"string|nullable",
            // "carte_potentiel_financement"=>"string|nullable",
            "cout_global"=>"numeric|nullable",
            "departements"=>"array|nullable",
            "communes"=>"array|nullable",
            "arrondissements"=>"array|nullable",
            "villages"=>"array|nullable",
            "partenaires_impliques"=>"array|nullable",

            
            // "intitule_projet"=>"string|required",
            // "reference_projet"=>"string|nullable",
            // "nature_projet"=>"string|in:Académique,Recherche",
            // "pilier_id"=>"numeric|exists:piliers,id",
            // "axe_id"=>"numeric|exists:axes,id",
            // "secteur_activite_projet_id"=>"numeric|exists:secteur_activite_projets,id",
            // "organe_tutelle_id"=>"numeric|exists:organe_tutelles,id",
            // "accord_cooperation_id"=>"numeric|exists:accord_cooperations,id",
            // "arrimage_odd_id"=>"numeric|exists:arrimage_odds,id",
            // "arrimage_pnd_id"=>"numeric|exists:arrimage_pnds,id",
            // "objectif_plan_strategique_structure_id"=>"numeric|exists:objectif_plan_strategique_structures,id",
            // "objectif_global"=>"string|nullable",
            // "description_projet"=>"string|nullable",
            // "carte_potentiel_financement"=>"string|nullable",
            // "cout_global"=>"numeric|nullable",
            // "departements"=>"array|nullable",
            // "communes"=>"array|nullable",
            // "arrondissements"=>"array|nullable",
            // "villages"=>"array|nullable",
            
        ];
    }
}
