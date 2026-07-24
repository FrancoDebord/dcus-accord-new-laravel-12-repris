<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Contenu du site public. actualites/bourses/contacts/newsletters/
 * services_dcus étaient déjà fonctionnellement sains (Phase 3 §9) ; contacts,
 * newsletters et services_dcus n'avaient même pas de fichier de migration
 * dans l'existant bien que les tables existent réellement en base (découvert
 * lors de la préparation de cette bascule) - schéma reconstitué directement
 * depuis la base de dev via DESCRIBE.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actualites', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('titre_actualite');
            $table->string('slug')->nullable();
            $table->longText('contenu');
            $table->string('images')->nullable();
            $table->string('fichiers')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('resume_actu')->nullable();
            $table->date('date_actu')->nullable();
            $table->unsignedInteger('compteur_vues')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('bourses', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('intitule_bourse');
            $table->string('provenance');
            $table->text('breve_description')->nullable();
            $table->longText('description');
            $table->dateTime('date_heure_cloture')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('contacts', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('nom');
            $table->string('email');
            $table->string('objet');
            $table->string('message');
            $table->timestamps();
        });

        Schema::create('newsletters', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('email')->unique();
            $table->timestamps();
        });

        Schema::create('services_dcus', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('sigle', 50);
            $table->string('nom_service');
            $table->text('mission_attribution');
            $table->string('photo_dirigeant')->nullable();
            $table->string('nom_prenom_dirigeant');
            $table->string('titre');
            $table->date('date_depuis')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services_dcus');
        Schema::dropIfExists('newsletters');
        Schema::dropIfExists('contacts');
        Schema::dropIfExists('bourses');
        Schema::dropIfExists('actualites');
    }
};
