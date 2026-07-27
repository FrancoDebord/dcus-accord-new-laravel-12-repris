<?php

namespace App\Services;

use App\Models\Partenaire;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class PartenaireService
{
    public function create(array $data, ?UploadedFile $logo, int $creatorUserId): Partenaire
    {
        unset($data['logo_image']);
        $data['slug'] = Str::slug($data['intitule']);
        $data['user_creator_id'] = $creatorUserId;

        if ($logo) {
            $data['logo'] = $this->storeLogo($logo);
        }

        return Partenaire::create($data);
    }

    public function update(Partenaire $partenaire, array $data, ?UploadedFile $logo): Partenaire
    {
        unset($data['logo_image']);
        $data['slug'] = Str::slug($data['intitule']);

        if ($logo) {
            $data['logo'] = $this->storeLogo($logo);
        }

        $partenaire->update($data);

        return $partenaire;
    }

    public function delete(Partenaire $partenaire): bool
    {
        return (bool) $partenaire->delete();
    }

    /**
     * Une "structure affiliée" est un Partenaire dont partenaire_parent_id est
     * renseigné (Phase 3 §2, fusion de structure_affiliee_partenaires). Le
     * formulaire dédié ne collecte ni pays ni catégorie d'institution (comme
     * l'ancien formulaire) : ces deux colonnes NOT NULL sont héritées du
     * partenaire parent.
     */
    public function createStructureAffiliee(array $data, Partenaire $parent, int $creatorUserId): Partenaire
    {
        $data['partenaire_parent_id'] = $parent->id;
        $data['pays_id'] = $parent->pays_id;
        $data['categorie_institution'] = $parent->categorie_institution;
        $data['categorie_partenariat'] = $parent->categorie_partenariat;

        return $this->create($data, null, $creatorUserId);
    }

    public function updateStructureAffiliee(Partenaire $structure, array $data, Partenaire $nouveauParent): Partenaire
    {
        $data['partenaire_parent_id'] = $nouveauParent->id;
        $data['pays_id'] = $nouveauParent->pays_id;
        $data['categorie_institution'] = $nouveauParent->categorie_institution;
        $data['categorie_partenariat'] = $nouveauParent->categorie_partenariat;

        return $this->update($structure, $data, null);
    }

    private function storeLogo(UploadedFile $logo): string
    {
        $dossier = 'storage/files/partenaires/';
        $fileName = time() . '-' . Str::slug($logo->getClientOriginalName()) . '.' . $logo->extension();
        $logo->move($dossier, $fileName);

        return $dossier . $fileName;
    }
}
