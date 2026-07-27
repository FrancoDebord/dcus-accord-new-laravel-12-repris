<?php

namespace App\Http\Requests\Admin\Partenaires;

use App\Models\Partenaire;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Objet RBAC "structure_affiliee_partenaire", distinct de "partenaires" bien
 * que porté par le même modèle Partenaire (Phase 3 §2) - la portée
 * (peutGererPartenaire) s'applique ici au partenaire PARENT visé, pas à la
 * structure elle-même (création : elle n'existe pas encore).
 */
class StructureAffilieePartenaireRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (! $this->user()) {
            return false;
        }

        $structure = $this->route('structure_partenaire');
        $operation = $structure ? 'edit' : 'create';

        if (! $this->user()->hasPermission('structure_affiliee_partenaire', $operation)) {
            return false;
        }

        $parent = Partenaire::find($this->input('partenaire_parent_id'));

        return $parent && $this->user()->peutGererPartenaire($parent);
    }

    public function rules(): array
    {
        $structure = $this->route('structure_partenaire');
        $id = $structure?->id;

        return [
            'intitule' => [
                'required', 'string', 'max:255',
                Rule::unique(Partenaire::class, 'intitule')->ignore($id),
            ],
            'sigle' => ['nullable', 'string', 'max:255'],
            'tel' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'bp' => ['nullable', 'string', 'max:255'],
            'breve_presentation' => ['nullable', 'string'],
            'partenaire_parent_id' => array_filter([
                'required',
                Rule::exists(Partenaire::class, 'id'),
                $id ? Rule::notIn([$id]) : null,
            ]),
        ];
    }
}
