<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnregistrerPartenaireRequest extends FormRequest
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
	  "nom_structure"=>"string|required|unique:partenaires,nom_structure|max:255",
	  "sigle"=>"string|nullable|unique:partenaires,sigle|max:255",
	  "tel"=>"string|nullable|unique:partenaires,tel|max:255",
	  "email"=>"string|nullable|unique:partenaires,email|max:255",
	  "statut"=>"string|required|max:255",
	  "categorie_partenaire"=>"string|required|max:255",
	  "partenaire_parent"=>"integer|nullable|exists:partenaires,id",
	  "pays_id"=>"string|required|exists:pays,id",
	  "bp"=>"string|nullable|max:255",
	  "breve_presentation"=>"string|nullable",
	  "latitude_partenaire"=>"numeric|nullable",
	  "longitude_partenaire"=>"numeric|nullable",
	  "type_partenaire"=>"string|required|exists:types_partenaires,intitule|max:255",
	  'logo' => 'nullable|max:2000|mimes:jpeg,png'
	];
	// return [
	//     "intitule"=>"string|required|unique:partenaires,intitule",
	//     "sigle"=>"string|required|unique:partenaires,sigle",
	//     "tel"=>"string|required|unique:partenaires,tel",
	//     "email"=>"string|required|unique:partenaires,email",
	//     "statut"=>"string|required|in:publique,privée,étrangère",
	//     "agree"=>"string|required|in:oui,non",
	//     "pays_id"=>"string|required|exists:pays,id",
	//     "bp"=>"string|nullable",
	//     "breve_presentation"=>"string|nullable",
	//     "type_partenaire"=>"string|required|exists:types_partenaires,intitule",
	//     'logo' => 'nullable|max:2000|mimes:jpeg,png'
	// ];
  }
}
