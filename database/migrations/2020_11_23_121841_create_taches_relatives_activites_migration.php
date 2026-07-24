<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTachesRelativesActivitesMigration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tache_activites', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();

            $table->string("intitule");



            $table->unsignedDouble("cout",50,10)->default(0.0);
            $table->string("source_financement")->nullable();
            $table->string("chronogramme")->nullable();
            $table->date("date_debut")->nullable();
            $table->date("date_fin")->nullable();
            $table->string("structure_responsable")->nullable();
            $table->string("structure_associee")->nullable();
            $table->string("mode_passation")->nullable();
            $table->string("observation")->nullable();

            $table->foreignId("activite_obj_spec_id");
            // $table->foreign("activite_id")
            //             ->references("id")
            //             ->on("activites_relatives_objectifs_specifiques")
            //             ->onDelete("cascade")
            //             ->onUpdate("cascade");

            $table->enum("etat_execution",[
                "en cours","terminé","abandonné"
            ])->default("en cours");

            $table->unsignedDecimal("pourcentage_execution")->default(0.0);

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
        Schema::dropIfExists('tache_activites');
    }
}
