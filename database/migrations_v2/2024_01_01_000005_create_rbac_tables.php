<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 3 §8 : RBAC corrigé. L'existant stockait la permission directement
 * dans role_permissions (role_id + object + operation), sans FK ni table
 * de permissions normalisée. Ici : une table permissions distincte (un
 * couple object/operation = un code de permission), liée aux rôles via un
 * vrai pivot, exploitée par des Policies/Gates (Phase 4 §2.2) plutôt que
 * par des vérifications ad hoc dans les contrôleurs.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('name', 50);
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('object', 55);
            $table->string('operation', 55);
            $table->string('definition_object')->default('');
            $table->unique(['object', 'operation']);
            $table->timestamps();
        });

        Schema::create('role_permission', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->unique(['role_id', 'permission_id']);
            $table->timestamps();
        });

        Schema::create('user_roles', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->unique(['user_id', 'role_id']);
            $table->timestamps();
        });

        // Remplace users.universite_id / users.structure_affiliee_id (CSV
        // texte explosé en PHP) : périmètre de partenaires (et de leurs
        // structures, qui sont désormais aussi des lignes `partenaires`)
        // qu'un utilisateur peut voir/gérer.
        Schema::create('user_partenaire_scopes', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('partenaire_id')->constrained('partenaires')->cascadeOnDelete();
            $table->unique(['user_id', 'partenaire_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_partenaire_scopes');
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('role_permission');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
    }
};
