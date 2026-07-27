<?php

namespace App\Http\Requests\Admin\Projets;

use App\Models\Participants;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ParticipantRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (! $this->user()) {
            return false;
        }

        $participant = $this->route('participant');

        return $participant
            ? $this->user()->can('update', $participant)
            : $this->user()->can('create', [Participants::class, Participants::class]);
    }

    public function rules(): array
    {
        $participant = $this->route('participant');

        return [
            'nom_complet' => [
                'required', 'string', 'max:255',
                Rule::unique(Participants::class, 'nom_complet')->ignore($participant?->id),
            ],
            'civilite' => ['required', Rule::in(['M', 'F'])],
        ];
    }
}
