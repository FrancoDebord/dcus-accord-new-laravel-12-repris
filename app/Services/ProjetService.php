<?php

namespace App\Services;

use App\Models\ObjectifSpecifique;
use App\Models\Projet;
use App\Models\ResultatAttendu;
use Illuminate\Support\Facades\DB;

/**
 * Remplace les deux mécanismes de session-staging concurrents de l'ancien
 * ProjetController/RequeteAjaxAdminController (~20 clés de session à eux
 * deux) par une soumission structurée unique, comme pour AccordService.
 *
 * Important, à la différence des pivots d'Accord : ObjectifSpecifique et
 * ResultatAttendu sont de vraies entités avec leur propre id, et
 * ActionProjet référence objectif_specifique_id. Un simple "delete + recrée
 * tout" (comme pour accord_partenaires) orphelinerait les actions existantes
 * à chaque modification du projet. Ces deux listes sont donc synchronisées
 * par diff (id présent = mise à jour, id absent = création, id existant non
 * soumis = suppression), jamais recréées à l'identique.
 */
class ProjetService
{
    public function create(array $data, array $objectifs, array $resultats, array $zones, array $beneficiaireIds, array $repartitionCouts, int $creatorUserId): Projet
    {
        return DB::connection('new')->transaction(function () use ($data, $objectifs, $resultats, $zones, $beneficiaireIds, $repartitionCouts, $creatorUserId) {
            $data['created_by_user_id'] = $creatorUserId;

            $projet = Projet::create($data);

            $this->syncObjectifs($projet, $objectifs);
            $this->syncResultats($projet, $resultats);
            $this->syncZones($projet, $zones);
            $this->syncBeneficiaires($projet, $beneficiaireIds);
            $this->syncRepartitionCouts($projet, $repartitionCouts);

            return $projet->fresh();
        });
    }

    public function update(Projet $projet, array $data, array $objectifs, array $resultats, array $zones, array $beneficiaireIds, array $repartitionCouts): Projet
    {
        return DB::connection('new')->transaction(function () use ($projet, $data, $objectifs, $resultats, $zones, $beneficiaireIds, $repartitionCouts) {
            $projet->update($data);

            $this->syncObjectifs($projet, $objectifs);
            $this->syncResultats($projet, $resultats);
            $this->syncZones($projet, $zones);
            $this->syncBeneficiaires($projet, $beneficiaireIds);
            $this->syncRepartitionCouts($projet, $repartitionCouts);

            return $projet->fresh();
        });
    }

    public function delete(Projet $projet): bool
    {
        return (bool) $projet->delete();
    }

    private function syncObjectifs(Projet $projet, array $objectifs): void
    {
        $keptIds = [];

        foreach ($objectifs as $o) {
            if (! empty($o['id'])) {
                $objectif = ObjectifSpecifique::where('projet_id', $projet->id)->find($o['id']);
                if ($objectif) {
                    $objectif->update(['intitule' => $o['intitule']]);
                    $keptIds[] = $objectif->id;

                    continue;
                }
            }

            $keptIds[] = $projet->objectifsSpecifiques()->create(['intitule' => $o['intitule']])->id;
        }

        $projet->objectifsSpecifiques()->whereNotIn('id', $keptIds)->get()->each->delete();
    }

    private function syncResultats(Projet $projet, array $resultats): void
    {
        $keptIds = [];

        foreach ($resultats as $r) {
            if (! empty($r['id'])) {
                $resultat = ResultatAttendu::where('projet_id', $projet->id)->find($r['id']);
                if ($resultat) {
                    $resultat->update(['intitule' => $r['intitule']]);
                    $keptIds[] = $resultat->id;

                    continue;
                }
            }

            $keptIds[] = $projet->resultatsAttendus()->create(['intitule' => $r['intitule']])->id;
        }

        $projet->resultatsAttendus()->whereNotIn('id', $keptIds)->get()->each->delete();
    }

    private function syncZones(Projet $projet, array $zones): void
    {
        DB::connection('new')->table('projet_zones')->where('projet_id', $projet->id)->delete();

        $rows = array_map(fn (array $z) => [
            'projet_id' => $projet->id,
            'zone_type' => $z['zone_type'],
            'zone_id' => $z['zone_id'],
            'intitule_zone' => $z['intitule_zone'] ?? null,
        ], $zones);

        if ($rows) {
            DB::connection('new')->table('projet_zones')->insert($rows);
        }
    }

    private function syncBeneficiaires(Projet $projet, array $beneficiaireIds): void
    {
        $projet->beneficiaires()->sync($beneficiaireIds);
    }

    private function syncRepartitionCouts(Projet $projet, array $repartitionCouts): void
    {
        DB::connection('new')->table('repartition_couts')->where('projet_id', $projet->id)->delete();

        $now = now();
        $rows = array_map(fn (array $r) => [
            'projet_id' => $projet->id,
            'rubrique' => $r['rubrique'],
            'valeur' => $r['valeur'] ?? 0,
            'partenaire_id' => $r['partenaire_id'] ?: null,
            'created_at' => $now,
            'updated_at' => $now,
        ], $repartitionCouts);

        if ($rows) {
            DB::connection('new')->table('repartition_couts')->insert($rows);
        }
    }
}
