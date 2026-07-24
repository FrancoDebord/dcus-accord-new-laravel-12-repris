<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;

/**
 * Étape 9 module 1 (gabarit) : logique commune aux référentiels simples
 * (axes, piliers, organes de tutelle, secteurs d'activité, ODD, PND,
 * objectifs de plan stratégique, natures d'accord). Remplace la logique
 * dupliquée dans chaque contrôleur (createOrUpdateX/activerDesactiverX/
 * supprimerX), sans validation ni autorisation (Phase 1 §3).
 */
class ReferentielService
{
    public function createOrUpdate(Model $model, ?int $id, array $data): Model
    {
        if ($id) {
            $model = $model->newQuery()->findOrFail($id);
            $model->update($data);

            return $model;
        }

        return $model->newQuery()->create($data);
    }

    public function toggleActive(Model $model): Model
    {
        $model->active = ! $model->active;
        $model->save();

        return $model;
    }

    public function delete(Model $model): bool
    {
        return (bool) $model->delete();
    }
}
