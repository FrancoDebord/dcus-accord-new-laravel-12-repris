<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVillagesMigration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('villages', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();

            $table->string("nom_village");

            $table->foreignId("arrondissement_id")->constrained();
            // $table->foreign("arrondissement_id")
            // ->references("id")
            // ->on("arrondissements")
            // ->onDelete("cascade")
            // ->onUpdate("cascade");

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
        Schema::dropIfExists('villages');
    }
}
