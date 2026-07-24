<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActivitesHorsProjetsMigration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('activites_hors_projets', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();

            $table->string("intitule_activite");

            $table->foreignId("accord_cooperation_id");
            // $table->foreign("accord_id")
            //             ->references("id")
            //             ->on("accords_cooperations")
            //             ->onDelete("cascade")
            //             ->onUpdate("cascade");

            $table->string("objectif_activite")->nullable();
            $table->date("date_activite")->nullable();
            $table->string("lieu_activite")->nullable();

            $table->integer("preside_par")->unsigned()->index();
            // $table->foreign("preside_par")
            // ->references("id")
            // ->on("participants")
            // ->onDelete("cascade")
            // ->onUpdate("cascade");
            


            $table->string("communication")->nullable();
            $table->string("resultats")->nullable();
            $table->unsignedDouble("montant",50,10);
            $table->unsignedDouble("budget_financement",50,10);
            $table->string("fichier_rapport")->nullable();
            $table->string("images")->nullable();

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
        Schema::dropIfExists('activites_hors_projets');
    }
}
