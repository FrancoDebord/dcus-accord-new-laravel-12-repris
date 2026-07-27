<?php

namespace App\Http\Requests\Admin\Projets;

use App\Enums\NatureProjet;
use App\Models\Accord;
use App\Models\ArrimageOdd;
use App\Models\ArrimagePnd;
use App\Models\Axe;
use App\Models\ObjectifPlanStrategiqueStructure;
use App\Models\OrganeTutelle;
use App\Models\Partenaire;
use App\Models\Pilier;
use App\Models\Projet;
use App\Models\SecteurActiviteProjet;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class ProjetRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (! $this->user()) {
            return false;
        }

        $projet = $this->route('projet');

        return $projet
            ? $this->user()->can('update', $projet)
            : $this->user()->can('create', Projet::class);
    }

    public function rules(): array
    {
        return [
            'intitule_projet' => ['required', 'string', 'max:255'],
            'reference_projet' => ['nullable', 'string', 'max:255'],
            'nature_projet' => ['required', new Enum(NatureProjet::class)],
            'accord_id' => ['required', Rule::exists(Accord::class, 'id')],
            'pilier_id' => ['nullable', Rule::exists(Pilier::class, 'id')],
            'axe_id' => ['nullable', Rule::exists(Axe::class, 'id')],
            'secteur_activite_projet_id' => ['nullable', Rule::exists(SecteurActiviteProjet::class, 'id')],
            'organe_tutelle_id' => ['nullable', Rule::exists(OrganeTutelle::class, 'id')],
            'arrimage_odd_id' => ['nullable', Rule::exists(ArrimageOdd::class, 'id')],
            'arrimage_pnd_id' => ['nullable', Rule::exists(ArrimagePnd::class, 'id')],
            'objectif_plan_strategique_structure_id' => ['nullable', Rule::exists(ObjectifPlanStrategiqueStructure::class, 'id')],
            'objectif_global' => ['nullable', 'string', 'max:255'],
            'description_projet' => ['nullable', 'string'],
            'carte_potentiel_financement' => ['nullable', 'string'],
            'cout_global' => ['nullable', 'numeric', 'min:0'],

            'objectifs' => ['nullable', 'array'],
            'objectifs.*.id' => ['nullable', 'integer'],
            'objectifs.*.intitule' => ['required', 'string', 'max:255'],

            'resultats' => ['nullable', 'array'],
            'resultats.*.id' => ['nullable', 'integer'],
            'resultats.*.intitule' => ['required', 'string', 'max:255'],

            'zones' => ['nullable', 'array'],
            'zones.*.zone_type' => ['required', Rule::in(['departement', 'commune', 'arrondissement', 'village'])],
            'zones.*.zone_id' => ['required', 'integer'],
            'zones.*.intitule_zone' => ['nullable', 'string', 'max:255'],

            'beneficiaires' => ['nullable', 'array'],
            'beneficiaires.*' => [Rule::exists(Partenaire::class, 'id')],

            'repartition_couts' => ['nullable', 'array'],
            'repartition_couts.*.rubrique' => ['required', 'string', 'max:255'],
            'repartition_couts.*.valeur' => ['nullable', 'numeric', 'min:0'],
            'repartition_couts.*.partenaire_id' => ['nullable', Rule::exists(Partenaire::class, 'id')],
        ];
    }

    public function projetData(): array
    {
        return $this->safe()->only([
            'intitule_projet', 'reference_projet', 'nature_projet', 'accord_id', 'pilier_id', 'axe_id',
            'secteur_activite_projet_id', 'organe_tutelle_id', 'arrimage_odd_id', 'arrimage_pnd_id',
            'objectif_plan_strategique_structure_id', 'objectif_global', 'description_projet',
            'carte_potentiel_financement', 'cout_global',
        ]);
    }
}
