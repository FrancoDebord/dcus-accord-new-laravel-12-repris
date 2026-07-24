<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnregistrerBesoinunivRequest extends FormRequest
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


            "domaine_formation"=>"string|required",
            "domaine_recherche"=>"nullable",
            "domaine_ntic"=>"nullable",
            "universites_beninoises"=>"nullable",
            "autres_universites_beninoises"=>"nullable",
            "universites_africaines"=>"nullable",
            "universites_americaines"=>"nullable",
            "universites_europennes"=>"nullable",
            "universites_japonaises"=>"nullable",
            "universites_chinoises"=>"nullable",
            "autres_universites_asiatiques"=>"nullable",
            "institutions_non_universitaires"=>"nullable",
            "avis_domaines_prioritaires_cooperation"=>"nullable",
            "actions_majeures_entreprendre"=>"nullable",
            "partenaire_id"=>"numeric|required",


        ];
    }
}
