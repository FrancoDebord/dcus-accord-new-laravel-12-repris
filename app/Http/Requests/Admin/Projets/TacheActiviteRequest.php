<?php

namespace App\Http\Requests\Admin\Projets;

use App\Enums\EtatExecution;
use App\Models\ActiviteActionProjet;
use App\Models\TacheActivite;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

/**
 * Réécriture complète (pas juste un renommage) : le Form Request legacy
 * validait activite_obj_spec_id (ancien nom de colonne, remplacé par
 * activite_relative_action_id) et structure_responsable/structure_associee
 * comme des FK vers organe_tutelles - alors que ce sont de simples chaînes
 * libres dans le schéma réel (bug déjà corrigé sur le modèle à l'Étape 8).
 */
class TacheActiviteRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (! $this->user()) {
            return false;
        }

        $tache = $this->route('taches_activite');

        return $tache
            ? $this->user()->can('update', $tache)
            : $this->user()->can('create', [TacheActivite::class, TacheActivite::class]);
    }

    public function rules(): array
    {
        return [
            'intitule' => ['required', 'string', 'max:255'],
            'cout' => ['nullable', 'numeric', 'min:0'],
            'source_financement' => ['nullable', 'string', 'max:255'],
            'chronogramme' => ['nullable', 'string', 'max:255'],
            'date_debut' => ['nullable', 'date'],
            'date_fin' => ['nullable', 'date'],
            'structure_responsable' => ['nullable', 'string', 'max:255'],
            'structure_associee' => ['nullable', 'string', 'max:255'],
            'mode_passation' => ['nullable', 'string', 'max:255'],
            'observation' => ['nullable', 'string'],
            'activite_relative_action_id' => ['required', Rule::exists(ActiviteActionProjet::class, 'id')],
            'etat_execution' => ['required', new Enum(EtatExecution::class)],
            'pourcentage_execution' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
