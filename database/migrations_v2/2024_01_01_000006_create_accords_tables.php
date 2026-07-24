<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 3 §3 : fusion de accord_cadres + accord_cooperations en une seule
 * table `accords` (discriminant `type`), avec un seul mécanisme de nature
 * (accord_natures, remplace colonne texte + pivot concurrent), un seul
 * pivot partenaire (accord_partenaires, remplace 3 mécanismes concurrents)
 * et le suivi d'étapes séparé des partenaires (accord_etapes).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accords', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->enum('type', ['cadre', 'cooperation']);
            $table->foreignId('accord_parent_id')->nullable()->constrained('accords')->nullOnDelete();
            $table->foreignId('partenaire_principal_id')->constrained('partenaires')->cascadeOnDelete();

            $table->string('intitule');
            $table->string('slug')->unique();
            $table->string('reference_accord')->nullable();
            $table->text('resume')->nullable();
            $table->longText('description_complete')->nullable();
            $table->string('domaine')->nullable();

            $table->enum('statut', ['brouillon', 'signe', 'en_cours', 'cloture', 'suspendu'])->default('brouillon');

            $table->date('date_signature');
            $table->date('date_premiere_signature')->nullable();

            $table->string('document_url')->nullable();
            $table->unsignedInteger('nb_vues')->default(0);
            $table->unsignedInteger('nb_telechargements')->default(0);
            $table->unsignedInteger('duree_annee')->nullable();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('partenaire_createur_raw')->nullable()
                ->comment('Valeur brute de l\'ancien champ partenaire_ayant_cree_accord, parfois au format CSV ("0,434") dans les données existantes - non réinterprétée');

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('accord_natures', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('accord_id')->constrained('accords')->cascadeOnDelete();
            $table->foreignId('nature_accord_id')->constrained('nature_accords')->cascadeOnDelete();
            $table->unique(['accord_id', 'nature_accord_id']);
            $table->timestamps();
        });

        Schema::create('accord_partenaires', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('accord_id')->constrained('accords')->cascadeOnDelete();
            // Nullable : pour le rôle 'etablissement_cible', une structure
            // affiliée précise (elle-même un partenaire, via partenaire_parent_id)
            // peut être visée, ou aucune en particulier ("Tous établissements"),
            // auquel cas seul le champ `appellation` porte l'information.
            $table->foreignId('partenaire_id')->nullable()->constrained('partenaires')->nullOnDelete();
            $table->enum('role', ['partie_beninoise', 'partie_etrangere', 'etablissement_cible', 'autre_signataire']);
            $table->string('appellation')->nullable()
                ->comment('Précision libre quand aucune structure précise n\'est visée (ex: "Tous les établissements")');
            $table->date('date_signature')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('accord_etapes', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('accord_id')->constrained('accords')->cascadeOnDelete();
            $table->foreignId('etape_accord_id')->constrained('etape_accords')->cascadeOnDelete();
            $table->string('info')->nullable();
            $table->dateTime('date_etape');
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accord_etapes');
        Schema::dropIfExists('accord_partenaires');
        Schema::dropIfExists('accord_natures');
        Schema::dropIfExists('accords');
    }
};
