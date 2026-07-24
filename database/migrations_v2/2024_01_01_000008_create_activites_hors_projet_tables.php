<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 3 §5 : les deux pivots participant<->activité incohérents
 * (participant_activites pour les projets, act_hors_projet_parts pour le
 * hors-projet) fusionnés en un seul pivot activite_participants avec
 * discriminant, plutôt que deux tables pour le même besoin fonctionnel.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participants', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('nom_complet');
            $table->enum('civilite', ['M', 'F']);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('activites_hors_projets', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('intitule_activite');
            $table->foreignId('accord_id')->constrained('accords')->cascadeOnDelete();
            $table->string('objectif_activite')->nullable();
            $table->date('date_activite')->nullable();
            $table->string('lieu_activite')->nullable();
            $table->foreignId('preside_par')->nullable()->constrained('participants')->nullOnDelete();
            $table->string('communication')->nullable();
            $table->string('resultats')->nullable();
            $table->decimal('montant', 20, 2)->default(0);
            $table->decimal('budget_financement', 20, 2)->default(0);
            $table->string('fichier_rapport')->nullable();
            $table->string('images')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('activite_participants', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('participant_id')->constrained('participants')->cascadeOnDelete();
            $table->enum('activite_type', ['projet', 'hors_projet']);
            $table->unsignedBigInteger('activite_id')
                ->comment('Reference activite_relatives_actions.id ou activites_hors_projets.id selon activite_type');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activite_participants');
        Schema::dropIfExists('activites_hors_projets');
        Schema::dropIfExists('participants');
    }
};
