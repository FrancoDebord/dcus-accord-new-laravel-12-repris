<?php

namespace App\Http\Requests\Admin\Utilisateurs;

use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * La grille de droits soumet une case à cocher par couple object#operation
 * (ex: "axe#read") - seule la présence de la clé compte (une case décochée
 * n'est simplement pas envoyée par le navigateur), donc pas de validation
 * par champ individuel ici : le contrôleur ne retient que les clés qui
 * correspondent à une permission réelle du catalogue.
 */
class SauvegarderDroitsRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('gerer-utilisateur', 'edit');
    }

    public function rules(): array
    {
        return [
            'intitule_role' => ['required', 'string', Rule::exists(Role::class, 'name')],
        ];
    }

    public function objectOperationPairs(): array
    {
        return array_keys($this->except(['intitule_role', '_token']));
    }
}
