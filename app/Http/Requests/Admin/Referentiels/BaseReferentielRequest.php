<?php

namespace App\Http\Requests\Admin\Referentiels;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Gabarit commun (Étape 9 module 1) : chaque référentiel a une seule colonne
 * de libellé, dont le nom varie (héritage des données existantes) - les
 * sous-classes ne fournissent que table(), colonne() et modelClass().
 */
abstract class BaseReferentielRequest extends FormRequest
{
    abstract protected function table(): string;

    abstract protected function colonne(): string;

    abstract protected function modelClass(): string;

    public function authorize(): bool
    {
        // Pas d'utilisateur connecté = pas d'autorisation (plutôt qu'une
        // erreur fatale). Note : le groupe de routes /admin n'a pas encore
        // le middleware auth au niveau du groupe (Étape 10 du plan, décision
        // actée) - cette vérification reste donc la seule barrière pour
        // l'instant sur ce module.
        if (! $this->user()) {
            return false;
        }

        $id = $this->input('id');
        $modelClass = $this->modelClass();

        return $id
            ? $this->user()->can('update', $modelClass::findOrFail($id))
            : $this->user()->can('create', [$modelClass, $modelClass]);
    }

    public function rules(): array
    {
        $id = $this->input('id');

        return [
            $this->colonne() => [
                'required', 'string', 'max:255',
                Rule::unique($this->table(), $this->colonne())->ignore($id),
            ],
        ];
    }
}
