<?php

namespace App\Http\Requests\Admin\Partenaires;

use App\Enums\CategorieInstitution;
use App\Enums\CategoriePartenariat;
use App\Models\Partenaire;
use App\Models\Pays;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

/**
 * Gabarit commun store/update (Étape 9 module 2) : le partenaire ciblé par
 * la requête est résolu via le binding de route ("partenaire", posé par les
 * routes resource) - présent en update/destroy, absent en store/create.
 */
abstract class BasePartenaireRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (! $this->user()) {
            return false;
        }

        $partenaire = $this->route('partenaire');

        return $partenaire
            ? $this->user()->can('update', $partenaire)
            : $this->user()->can('create', Partenaire::class);
    }

    public function rules(): array
    {
        $partenaire = $this->route('partenaire');
        $id = $partenaire?->id;

        return [
            'intitule' => [
                'required', 'string', 'max:255',
                Rule::unique(Partenaire::class, 'intitule')->ignore($id),
            ],
            'sigle' => [
                'nullable', 'string', 'max:255',
                Rule::unique(Partenaire::class, 'sigle')->ignore($id),
            ],
            'tel' => [
                'nullable', 'string', 'max:255',
                Rule::unique(Partenaire::class, 'tel')->ignore($id),
            ],
            'email' => [
                'nullable', 'email', 'max:255',
                Rule::unique(Partenaire::class, 'email')->ignore($id),
            ],
            'bp' => ['nullable', 'string', 'max:255'],
            'pays_id' => ['required', Rule::exists(Pays::class, 'id')],
            'categorie_institution' => ['required', new Enum(CategorieInstitution::class)],
            'categorie_partenariat' => ['nullable', new Enum(CategoriePartenariat::class)],
            'partenaire_parent_id' => array_filter([
                'nullable',
                Rule::exists(Partenaire::class, 'id'),
                // Une structure ne peut pas devenir sa propre structure parente
                // (uniquement pertinent en modification, $id est absent en création).
                $id ? Rule::notIn([$id]) : null,
            ]),
            'breve_presentation' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'a_la_une' => ['nullable', 'boolean'],
            'logo_image' => ['nullable', 'file', 'max:2000', 'mimes:jpeg,png'],
        ];
    }
}
