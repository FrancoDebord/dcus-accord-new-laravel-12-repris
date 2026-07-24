<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateObjectifsSpecifiquesMigration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('objectif_specifiques', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string("intitule");

            $table->foreignId("projet_id")->constrained();

            // $table->foreign("projet_id")
            //             ->references("id")
            //             ->on("projets")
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
        Schema::dropIfExists('objectif_specifiques');
    }
}
