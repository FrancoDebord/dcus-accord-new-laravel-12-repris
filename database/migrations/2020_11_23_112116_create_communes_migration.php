<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommunesMigration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('communes', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string("nom_commune");

            $table->foreignId("departement_id")->constrained();
            // $table->foreign("departement_id")
            //             ->references("id")
            //             ->on("departements")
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
        Schema::dropIfExists('communes');
    }
}
