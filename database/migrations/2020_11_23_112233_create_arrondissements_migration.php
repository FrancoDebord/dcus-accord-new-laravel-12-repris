<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArrondissementsMigration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('arrondissements', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string("nom_arrondissement");

            $table->foreignId("commune_id")->constrained();
            // $table->foreign("commune_id")
            // ->references("id")
            // ->on("communes")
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
        Schema::dropIfExists('arrondissements');
    }
}
