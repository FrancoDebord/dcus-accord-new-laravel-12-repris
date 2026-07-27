<?php

namespace App\Http\Requests\Admin\Accords;

use App\Enums\AccordPartenaireRole;
use App\Enums\AccordStatut;
use App\Enums\AccordType;
use App\Models\Accord;
use App\Models\EtapeAccord;
use App\Models\NatureAccord;
use App\Models\Partenaire;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

/**
 * Gabarit commun accord-cooperation/accord-cadre (Étape 9 module 3) : même
 * modèle Accord, même Service/Policy, seul le type (et le nom de la route
 * bindée : "accord_cooperation" ou "accord_cadre") diffère.
 */
abstract class BaseAccordRequest extends FormRequest
{
    abstract protected function type(): AccordType;

    protected function accord(): ?Accord
    {
        return $this->route('accord_cooperation') ?? $this->route('accord_cadre');
    }

    public function authorize(): bool
    {
        if (! $this->user()) {
            return false;
        }

        $accord = $this->accord();

        return $accord
            ? $this->user()->can('update', $accord)
            : $this->user()->can('create', [Accord::class, $this->type()]);
    }

    public function rules(): array
    {
        $accord = $this->accord();

        return [
            'intitule' => ['required', 'string', 'max:255'],
            'reference_accord' => ['nullable', 'string', 'max:255'],
            'resume' => ['nullable', 'string'],
            'description_complete' => ['nullable', 'string'],
            'domaine' => ['nullable', 'string', 'max:255'],
            'statut' => ['required', new Enum(AccordStatut::class)],
            'date_signature' => ['required', 'date'],
            'date_premiere_signature' => ['nullable', 'date'],
            'duree_annee' => ['nullable', 'integer', 'min:0'],
            'partenaire_principal_id' => ['required', Rule::exists(Partenaire::class, 'id')],
            'accord_parent_id' => array_filter([
                'nullable',
                Rule::exists(Accord::class, 'id'),
                $accord ? Rule::notIn([$accord->id]) : null,
            ]),
            'document' => ['nullable', 'file', 'max:5000', 'mimes:pdf,doc,docx'],

            'partenaires' => ['nullable', 'array'],
            'partenaires.*.partenaire_id' => ['nullable', Rule::exists(Partenaire::class, 'id')],
            'partenaires.*.role' => ['required', new Enum(AccordPartenaireRole::class)],
            'partenaires.*.appellation' => ['nullable', 'string', 'max:255'],
            'partenaires.*.date_signature' => ['nullable', 'date'],

            'natures' => ['nullable', 'array'],
            'natures.*' => [Rule::exists(NatureAccord::class, 'id')],

            'etapes' => ['nullable', 'array'],
            'etapes.*.etape_accord_id' => ['required', Rule::exists(EtapeAccord::class, 'id')],
            'etapes.*.info' => ['nullable', 'string', 'max:255'],
            'etapes.*.date_etape' => ['required', 'date'],
            'etapes.*.active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Champs propres à la table accords (exclut document/partenaires/
     * natures/etapes, gérés séparément par AccordService).
     */
    public function accordData(): array
    {
        return $this->safe()->only([
            'reference_accord', 'resume', 'description_complete', 'domaine',
            'statut', 'date_signature', 'date_premiere_signature', 'duree_annee',
            'partenaire_principal_id', 'accord_parent_id', 'intitule',
        ]);
    }
}
