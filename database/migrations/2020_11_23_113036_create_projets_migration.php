<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjetsMigration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('projets', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string("intitule_projet");
            $table->string("reference_projet")->nullable();
            $table->enum("nature_projet",["Académique","Recherche"])->default("Académique");




            $table->foreignId("pilier_id");
            // $table->foreign("pilier_id")
            //             ->references("id")
            //             ->on("piliers")
            //             ->onDelete("cascade")
            //             ->onUpdate("cascade");


            $table->foreignId("axe_id");
            // $table->foreign("axe_id")
            //             ->references("id")
            //             ->on("axes")
            //             ->onDelete("cascade")
            //             ->onUpdate("cascade");

            $table->foreignId("secteur_activite_projet_id");
            // $table->foreign("secteur_activite_id")
            //             ->references("id")
            //             ->on("secteurs_activites_projets")
            //             ->onDelete("cascade")
            //             ->onUpdate("cascade");


            $table->foreignId("organe_tutelle_id");
            // $table->foreign("organe_tutelle_id")
            //             ->references("id")
            //             ->on("organes_tutelles")
            //             ->onDelete("cascade")
            //             ->onUpdate("cascade");

            $table->foreignId("accord_cooperation_id");
            // $table->foreign("accord_id")
            //             ->references("id")
            //             ->on("accords_cooperations")
            //             ->onDelete("cascade")
            //             ->onUpdate("cascade");


            $table->foreignId("arrimage_odd_id");
            // $table->foreign("odd_id")
            //             ->references("id")
            //             ->on("arrimage_odd")
            //             ->onDelete("cascade")
            //             ->onUpdate("cascade");



            $table->foreignId("arrimage_pnd_id");
            // $table->foreign("pnd_id")
            //             ->references("id")
            //             ->on("arrimage_pnd")
            //             ->onDelete("cascade")
            //             ->onUpdate("cascade");


            $table->foreignId("objectif_plan_strategique_structure_id");

            // $table->foreign("objectif_plan_strategique_id")
            //             ->references("id")
            //             ->on("objectifs_plans_strategiques_structure")
            //             ->onDelete("cascade")
            //             ->onUpdate("cascade");

            $table->string("objectif_global",255)->nullable();
            $table->longText("description_projet")->nullable();
            $table->longText("carte_potentiel_financement")->nullable();

            $table->unsignedDouble("cout_global",50,10)->default(0.0);
            $table->string("zones_intervention")->nullable()
            ->comment("Enregistré sous la forme : par ex : Zou#departement@cotonou#commune@malé#village@#kpakpamè#arrondissement");



            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('projets');
    }
}
