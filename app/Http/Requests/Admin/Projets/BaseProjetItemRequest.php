<?php

namespace App\Http\Requests\Admin\Projets;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Gabarit commun pour les entités simples du cluster Projets (intitulé +
 * parent) : ActionProjet (parent ObjectifSpecifique), ActiviteActionProjet
 * (parent ActionProjet). Autorise via ProjetItemPolicy (enregistrée pour ces
 * modèles dans AuthServiceProvider).
 */
abstract class BaseProjetItemRequest extends FormRequest
{
    abstract protected function modelClass(): string;

    abstract protected function routeParam(): string;

    abstract protected function parentField(): string;

    abstract protected function parentModelClass(): string;

    public function authorize(): bool
    {
        if (! $this->user()) {
            return false;
        }

        $model = $this->route($this->routeParam());
        $modelClass = $this->modelClass();

        return $model
            ? $this->user()->can('update', $model)
            : $this->user()->can('create', [$modelClass, $modelClass]);
    }

    public function rules(): array
    {
        return [
            'intitule' => ['required', 'string', 'max:255'],
            $this->parentField() => ['required', Rule::exists($this->parentModelClass(), 'id')],
        ];
    }
}
