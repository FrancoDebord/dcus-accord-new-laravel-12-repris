<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 3 §4 : projets - les 8 FK commentées dans l'existant (pilier, axe,
 * secteur, organe, accord, ODD, PND, objectif stratégique) sont réellement
 * posées. zones_intervention (chaîne encodée maison) remplacée par le pivot
 * projet_zones. beneficiaires_projets reçoit enfin sa FK projet_id, absente
 * depuis sa création dans l'existant.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projets', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('intitule_projet');
            $table->string('reference_projet')->nullable();
            $table->enum('nature_projet', ['academique', 'recherche'])->default('academique');

            $table->foreignId('accord_id')->constrained('accords')->cascadeOnDelete();
            $table->foreignId('pilier_id')->nullable()->constrained('piliers')->nullOnDelete();
            $table->foreignId('axe_id')->nullable()->constrained('axes')->nullOnDelete();
            $table->foreignId('secteur_activite_projet_id')->nullable()->constrained('secteur_activite_projets')->nullOnDelete();
            $table->foreignId('organe_tutelle_id')->nullable()->constrained('organe_tutelles')->nullOnDelete();
            $table->foreignId('arrimage_odd_id')->nullable()->constrained('arrimage_odds')->nullOnDelete();
            $table->foreignId('arrimage_pnd_id')->nullable()->constrained('arrimage_pnds')->nullOnDelete();
            $table->foreignId('objectif_plan_strategique_structure_id')->nullable()
                ->constrained('objectif_plan_strategique_structures')->nullOnDelete();

            $table->string('objectif_global')->nullable();
            $table->longText('description_projet')->nullable();
            $table->longText('carte_potentiel_financement')->nullable();
            $table->decimal('cout_global', 20, 2)->default(0);
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('objectif_specifiques', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('intitule');
            $table->foreignId('projet_id')->nullable()->constrained('projets')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('actions_obj_specifiques', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('intitule');
            $table->foreignId('objectif_specifique_id')->nullable()->constrained('objectif_specifiques')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('activite_relatives_actions', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('intitule');
            $table->foreignId('action_obj_specifique_id')->nullable()->constrained('actions_obj_specifiques')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tache_activites', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('intitule');
            $table->decimal('cout', 20, 2)->default(0);
            $table->string('source_financement')->nullable();
            $table->string('chronogramme')->nullable();
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->string('structure_responsable')->nullable();
            $table->string('structure_associee')->nullable();
            $table->string('mode_passation')->nullable();
            $table->string('observation')->nullable();
            $table->foreignId('activite_relative_action_id')->nullable()->constrained('activite_relatives_actions')->nullOnDelete();
            $table->enum('etat_execution', ['en_cours', 'termine', 'abandonne'])->default('en_cours');
            $table->decimal('pourcentage_execution', 5, 2)->unsigned()->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('resultat_attendus', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('intitule');
            $table->foreignId('projet_id')->nullable()->constrained('projets')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('repartition_couts', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('rubrique');
            $table->decimal('valeur', 20, 2)->default(0);
            $table->foreignId('partenaire_id')->nullable()->constrained('partenaires')->nullOnDelete();
            $table->foreignId('projet_id')->constrained('projets')->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('beneficiaires_projets', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('projet_id')->constrained('projets')->cascadeOnDelete();
            $table->foreignId('partenaire_id')->constrained('partenaires')->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('projet_zones', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('projet_id')->constrained('projets')->cascadeOnDelete();
            $table->enum('zone_type', ['departement', 'commune', 'arrondissement', 'village']);
            $table->unsignedBigInteger('zone_id');
            $table->string('intitule_zone')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projet_zones');
        Schema::dropIfExists('beneficiaires_projets');
        Schema::dropIfExists('repartition_couts');
        Schema::dropIfExists('resultat_attendus');
        Schema::dropIfExists('tache_activites');
        Schema::dropIfExists('activite_relatives_actions');
        Schema::dropIfExists('actions_obj_specifiques');
        Schema::dropIfExists('objectif_specifiques');
        Schema::dropIfExists('projets');
    }
};
