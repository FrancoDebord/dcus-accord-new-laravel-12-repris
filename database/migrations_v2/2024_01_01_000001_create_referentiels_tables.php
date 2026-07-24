<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Référentiels sans dépendance. Phase 3 §9 : structure conservée telle
 * quelle (déjà saine), seul le champ "active" (autrefois ajouté après coup
 * en enum oui/non sur certaines tables) est unifié en booléen dès la création.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pays', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('nom_pays');
            $table->string('code_indicatif')->nullable();
            $table->string('continent');
            $table->string('longitude')->nullable();
            $table->string('latitude')->nullable();
            $table->string('drapeau')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('nature_accords', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('intitule_nature');
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('etape_accords', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('intitule');
            $table->enum('type_information_additionnelle', ['oui_non', 'date', 'text', 'néant'])->default('néant');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('axes', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('intitule_axe');
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('piliers', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('intitule_pilier');
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('organe_tutelles', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('intitule_organe');
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('secteur_activite_projets', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('intitule_secteur');
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('arrimage_odds', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('intitule_objectif');
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('arrimage_pnds', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('intitule_objectif');
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('objectif_plan_strategique_structures', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('intitule_objectif');
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('type_besoins', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('libelle_besoin');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('type_besoins');
        Schema::dropIfExists('objectif_plan_strategique_structures');
        Schema::dropIfExists('arrimage_pnds');
        Schema::dropIfExists('arrimage_odds');
        Schema::dropIfExists('secteur_activite_projets');
        Schema::dropIfExists('organe_tutelles');
        Schema::dropIfExists('piliers');
        Schema::dropIfExists('axes');
        Schema::dropIfExists('etape_accords');
        Schema::dropIfExists('nature_accords');
        Schema::dropIfExists('pays');
    }
};
