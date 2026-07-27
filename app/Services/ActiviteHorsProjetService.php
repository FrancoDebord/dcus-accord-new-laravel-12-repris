<?php

namespace App\Services;

use App\Models\ActiviteHorsProjet;
use Illuminate\Http\UploadedFile;

class ActiviteHorsProjetService
{
    public function create(array $data, array $participantIds, ?UploadedFile $fichierRapport, ?UploadedFile $images): ActiviteHorsProjet
    {
        $data = $this->withUploads($data, $fichierRapport, $images);

        $activite = ActiviteHorsProjet::create($data);
        $activite->participants()->sync($this->withActiviteType($participantIds));

        return $activite;
    }

    public function update(ActiviteHorsProjet $activite, array $data, array $participantIds, ?UploadedFile $fichierRapport, ?UploadedFile $images): ActiviteHorsProjet
    {
        $data = $this->withUploads($data, $fichierRapport, $images);

        $activite->update($data);
        $activite->participants()->sync($this->withActiviteType($participantIds));

        return $activite;
    }

    /**
     * wherePivot() ne filtre que les lectures : sans préciser explicitement
     * la valeur pivot ici, sync()/attach() insère activite_type sans valeur,
     * et MySQL retombe silencieusement sur la première valeur de l'enum
     * ("projet") - bug réel trouvé en testant bout en bout, pas par relecture.
     */
    private function withActiviteType(array $participantIds): array
    {
        return array_fill_keys($participantIds, ['activite_type' => 'hors_projet']);
    }

    public function delete(ActiviteHorsProjet $activite): bool
    {
        return (bool) $activite->delete();
    }

    private function withUploads(array $data, ?UploadedFile $fichierRapport, ?UploadedFile $images): array
    {
        if ($fichierRapport) {
            $data['fichier_rapport'] = $this->store($fichierRapport, 'rapports');
        }

        if ($images) {
            $data['images'] = $this->store($images, 'images');
        }

        return $data;
    }

    private function store(UploadedFile $file, string $sousDossier): string
    {
        $dossier = "storage/files/activites_hors_projet/{$sousDossier}/";
        $fileName = time() . '-' . \Illuminate\Support\Str::random(8) . '.' . $file->extension();
        $file->move($dossier, $fileName);

        return $dossier . $fileName;
    }
}
