<?php

namespace App\Services;

use App\Enums\AccordPartenaireRole;
use App\Enums\AccordType;
use App\Models\Accord;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Remplace le mécanisme legacy de "staging" en session (~15 clés de session
 * réparties sur 2 contrôleurs, cf. plan de migration) par une soumission
 * structurée en un seul POST (partenaires[], natures[], etapes[] en tableaux
 * imbriqués), traitée ici de façon transactionnelle. Élimine aussi la
 * fragilité de l'ancien update() ("nuke and recreate depuis la session" :
 * toute donnée non re-primée dans la session était silencieusement perdue).
 */
class AccordService
{
    public function create(AccordType $type, array $data, array $partenaires, array $natureIds, array $etapes, ?UploadedFile $document, int $creatorUserId): Accord
    {
        return DB::connection('new')->transaction(function () use ($type, $data, $partenaires, $natureIds, $etapes, $document, $creatorUserId) {
            $data['type'] = $type;
            $data['slug'] = $this->slugUnique($data['intitule']);
            $data['created_by_user_id'] = $creatorUserId;

            if ($document) {
                $data['document_url'] = $this->storeDocument($document, $data['intitule']);
            }

            $accord = Accord::create($data);

            $this->syncPartenaires($accord, $partenaires);
            $this->syncNatures($accord, $natureIds);
            $this->syncEtapes($accord, $etapes);

            return $accord->fresh();
        });
    }

    public function update(Accord $accord, array $data, array $partenaires, array $natureIds, array $etapes, ?UploadedFile $document): Accord
    {
        return DB::connection('new')->transaction(function () use ($accord, $data, $partenaires, $natureIds, $etapes, $document) {
            $data['slug'] = $this->slugUnique($data['intitule'], $accord->id);

            if ($document) {
                $data['document_url'] = $this->storeDocument($document, $data['intitule']);
            }

            $accord->update($data);

            $this->syncPartenaires($accord, $partenaires);
            $this->syncNatures($accord, $natureIds);
            $this->syncEtapes($accord, $etapes);

            return $accord->fresh();
        });
    }

    public function delete(Accord $accord): bool
    {
        return (bool) $accord->delete();
    }

    /**
     * Remplacement complet plutôt qu'un diff : un accord compte toujours
     * quelques partenaires (pas des milliers), et ceci élimine la classe de
     * bug la plus fréquente dans l'ancien code (données orphelines quand la
     * session n'était pas correctement re-primée).
     */
    private function syncPartenaires(Accord $accord, array $partenaires): void
    {
        DB::connection('new')->table('accord_partenaires')->where('accord_id', $accord->id)->delete();

        $now = now();

        // Le partenaire principal a toujours sa propre ligne de pivot en plus
        // de la FK accords.partenaire_principal_id (cohérence avec les
        // données migrées - cf. Étape 7 - et nécessaire pour que les requêtes
        // via $accord->partenaires() le retrouvent comme n'importe quel autre
        // signataire). Le formulaire ne soumet que les partenaires additionnels.
        $rows = [[
            'accord_id' => $accord->id,
            'partenaire_id' => $accord->partenaire_principal_id,
            'role' => AccordPartenaireRole::PartieBeninoise->value,
            'appellation' => null,
            'date_signature' => $accord->date_premiere_signature ?? $accord->date_signature,
            'created_at' => $now,
            'updated_at' => $now,
        ]];

        foreach ($partenaires as $p) {
            $rows[] = [
                'accord_id' => $accord->id,
                'partenaire_id' => $p['partenaire_id'] ?: null,
                'role' => $p['role'],
                'appellation' => $p['appellation'] ?? null,
                'date_signature' => $p['date_signature'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::connection('new')->table('accord_partenaires')->insert($rows);
    }

    private function syncNatures(Accord $accord, array $natureIds): void
    {
        $accord->natures()->sync($natureIds);
    }

    private function syncEtapes(Accord $accord, array $etapes): void
    {
        DB::connection('new')->table('accord_etapes')->where('accord_id', $accord->id)->delete();

        $now = now();
        $rows = array_map(fn (array $e) => [
            'accord_id' => $accord->id,
            'etape_accord_id' => $e['etape_accord_id'],
            'info' => $e['info'] ?? null,
            'date_etape' => $e['date_etape'],
            'active' => $e['active'] ?? true,
            'created_at' => $now,
            'updated_at' => $now,
        ], $etapes);

        if ($rows) {
            DB::connection('new')->table('accord_etapes')->insert($rows);
        }
    }

    private function slugUnique(string $intitule, ?int $ignoreId = null): string
    {
        $base = Str::slug($intitule);
        $slug = $base;
        $suffix = 2;

        while (
            Accord::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $suffix++;
        }

        return $slug;
    }

    private function storeDocument(UploadedFile $document, string $intitule): string
    {
        $dossier = 'storage/files/accords/';
        $fileName = time() . '-' . Str::slug($intitule) . '.' . $document->extension();
        $document->move($dossier, $fileName);

        return $dossier . $fileName;
    }
}
