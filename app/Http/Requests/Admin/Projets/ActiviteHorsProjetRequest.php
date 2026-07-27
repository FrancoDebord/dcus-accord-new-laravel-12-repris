<?php

namespace App\Http\Requests\Admin\Projets;

use App\Models\Accord;
use App\Models\ActiviteHorsProjet;
use App\Models\Participants;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActiviteHorsProjetRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (! $this->user()) {
            return false;
        }

        $activite = $this->route('activitehorsprojet');

        return $activite
            ? $this->user()->can('update', $activite)
            : $this->user()->can('create', [ActiviteHorsProjet::class, ActiviteHorsProjet::class]);
    }

    public function rules(): array
    {
        $activite = $this->route('activitehorsprojet');

        return [
            'accord_id' => ['required', Rule::exists(Accord::class, 'id')],
            'intitule_activite' => [
                'required', 'string', 'max:255',
                Rule::unique(ActiviteHorsProjet::class, 'intitule_activite')->ignore($activite?->id),
            ],
            'objectif_activite' => ['nullable', 'string', 'max:255'],
            'lieu_activite' => ['nullable', 'string', 'max:255'],
            'communication' => ['nullable', 'string', 'max:255'],
            'resultats' => ['nullable', 'string', 'max:255'],
            'montant' => ['nullable', 'numeric', 'min:0'],
            'budget_financement' => ['nullable', 'numeric', 'min:0'],
            'date_activite' => ['nullable', 'date'],
            'preside_par' => ['nullable', Rule::exists(Participants::class, 'id')],
            'participants' => ['nullable', 'array'],
            'participants.*' => [Rule::exists(Participants::class, 'id')],
            'fichier_rapport' => ['nullable', 'file', 'max:5000'],
            'images' => ['nullable', 'file', 'image', 'max:5000'],
        ];
    }
}
