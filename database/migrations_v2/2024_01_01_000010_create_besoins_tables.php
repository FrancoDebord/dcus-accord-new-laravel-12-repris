<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Deux systèmes distincts et parallèles dans l'existant, tous deux conservés
 * (pas fusionnés à tort) :
 * 1. besoins_universites : formulaire de recensement rempli par un partenaire
 *    (BesoinUniversiteController) - FK partenaire_id enfin posée, colonnes
 *    de listing texte libre conservées telles quelles (normalisation complète
 *    non tentée ici : nécessite une décision métier sur le référentiel cible,
 *    hors périmètre d'une bascule de schéma fidèle aux données existantes).
 * 2. infos_besoins/besoins/partenaires_besoins : expression de besoin liée à
 *    un demandeur (BesoinController) - le pseudo-polymorphisme texte
 *    (type_demandeur/type_partenaire distinguant "partenaire" vs "structure
 *    affiliée") disparaît car les structures sont désormais des lignes
 *    `partenaires` comme les autres (Phase 3 §2) : une seule FK directe
 *    suffit dans les deux cas.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('besoins_universites', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('domaine_formation')->nullable();
            $table->string('domaine_recherche')->nullable();
            $table->string('domaine_ntic')->nullable();
            $table->string('universites_beninoises')->nullable();
            $table->string('autres_universites_beninoises')->nullable();
            $table->string('universites_africaines')->nullable();
            $table->string('universites_americaines')->nullable();
            $table->string('universites_europeennes')->nullable();
            $table->string('universites_japonaises')->nullable();
            $table->string('universites_chinoises')->nullable();
            $table->string('autres_universites_asiatiques')->nullable();
            $table->string('institutions_non_universitaires')->nullable();
            $table->string('avis_domaines_prioritaires_cooperation')->nullable();
            $table->string('actions_majeures_entreprendre')->nullable();
            $table->foreignId('partenaire_id')->constrained('partenaires')->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('infos_besoins', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('demandeur_partenaire_id')->constrained('partenaires')->cascadeOnDelete();
            $table->longText('description_besoin')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('besoins', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('libelle_besoin');
            $table->foreignId('infos_besoin_id')->constrained('infos_besoins')->cascadeOnDelete();
            $table->foreignId('type_besoin_id')->nullable()->constrained('type_besoins')->nullOnDelete();
            $table->string('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('partenaires_besoins', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('infos_besoin_id')->constrained('infos_besoins')->cascadeOnDelete();
            $table->foreignId('partenaire_id')->constrained('partenaires')->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partenaires_besoins');
        Schema::dropIfExists('besoins');
        Schema::dropIfExists('infos_besoins');
        Schema::dropIfExists('besoins_universites');
    }
};
