<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActivitesRelativesProjetsMigration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('activite_relatives_actions', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();

            $table->string("intitule");

            $table->foreignId("actions_obj_specifique_id");
            // $table->foreign("objectif_specifique_id")
            //             ->references("id")
            //             ->on("objectifs_specifiques")
            //             ->onDelete("cascade")
            //             ->onUpdate("cascade");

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
        Schema::dropIfExists('activite_relatives_actions');
    }
}
