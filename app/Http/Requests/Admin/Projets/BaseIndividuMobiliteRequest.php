<?php

namespace App\Http\Requests\Admin\Projets;

use App\Enums\TypeIndividuMobilite;
use App\Models\IndividuMobilite;
use App\Models\Partenaire;
use App\Models\Pays;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Gabarit commun etudiant/enseignant (Étape 9 module 4) : même modèle fusionné
 * IndividuMobilite (Phase 3 §6), seul le type (et le nom de la route bindée)
 * diffère - comme AccordCooperationRequest/AccordCadreRequest.
 */
abstract class BaseIndividuMobiliteRequest extends FormRequest
{
    abstract protected function type(): TypeIndividuMobilite;

    abstract protected function routeParam(): string;

    public function authorize(): bool
    {
        if (! $this->user()) {
            return false;
        }

        $individu = $this->route($this->routeParam());

        return $individu
            ? $this->user()->can('update', $individu)
            : $this->user()->can('create', [IndividuMobilite::class, $this->type()]);
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'date_naissance' => ['required', 'date'],
            'sexe' => ['required', Rule::in(['M', 'F'])],
            'email' => ['nullable', 'email', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:255'],
            'lieu_naissance' => ['nullable', 'string', 'max:255'],
            'partenaire_id' => ['required', Rule::exists(Partenaire::class, 'id')],
            'pays_id' => ['required', Rule::exists(Pays::class, 'id')],
        ];
    }
}
