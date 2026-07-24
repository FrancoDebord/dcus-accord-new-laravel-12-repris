<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 3 §6 : etudiants_internationaux + enseignants_internationaux
 * (schémas identiques à la colonne près) fusionnés en une seule table avec
 * discriminant. La FK "ecole_id" - qui référençait en réalité une structure
 * affiliée - pointe désormais vers `partenaires` (fusion actée en Phase 3 §2).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('individus_mobilite', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->enum('type_individu', ['etudiant', 'enseignant']);
            $table->string('nom');
            $table->string('prenom');
            $table->date('date_naissance');
            $table->enum('sexe', ['M', 'F']);
            $table->string('email')->nullable();
            $table->string('telephone')->nullable();
            $table->string('lieu_naissance')->nullable();
            $table->foreignId('partenaire_id')->constrained('partenaires')->cascadeOnDelete();
            $table->foreignId('pays_id')->constrained('pays')->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('individus_mobilite');
    }
};
