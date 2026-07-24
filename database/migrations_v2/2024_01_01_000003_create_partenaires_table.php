<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 3 §2 : table unifiée. Absorbe structure_affiliee_partenaires (via
 * l'auto-référence partenaire_parent_id, déjà le mécanisme réellement utilisé
 * par la majorité du code actuel) et remplace statut/type_partenaire par
 * categorie_institution, qui porte aussi la distinction EPES demandée par
 * le porteur de mission (colonne dédiée, même table).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partenaires', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('partenaire_parent_id')->nullable()->constrained('partenaires')->nullOnDelete();
            $table->string('intitule');
            $table->string('slug')->nullable();
            $table->string('sigle')->nullable();
            $table->string('tel')->nullable();
            $table->string('email')->nullable();
            $table->string('bp')->nullable();
            $table->foreignId('pays_id')->constrained('pays')->cascadeOnDelete();

            $table->enum('categorie_institution', [
                'universite_publique_beninoise', 'epes', 'partenaire_etranger', 'autre',
            ])->default('autre');

            $table->enum('categorie_partenariat', ['bilateral', 'multilateral'])->nullable();

            $table->text('breve_presentation')->nullable();
            $table->string('logo')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->boolean('agree')->default(true);
            $table->boolean('afficher')->default(true);
            $table->boolean('a_la_une')->default(false);
            $table->unsignedBigInteger('user_creator_id')->nullable()
                ->comment('Pas de contrainte FK : cette table est créée avant users dans l\'ordre des migrations');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partenaires');
    }
};
