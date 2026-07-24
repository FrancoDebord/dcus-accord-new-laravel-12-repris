<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRepartitionsCoutsMigration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('repartition_couts', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string("rubrique");
            $table->unsignedDouble("valeur",50,10)->default(0.0);

            $table->integer("partenaire_id")->nullable();
            // $table->foreign("partenaire_id")
            //             ->references("id")
            //             ->on("partenaires")
            //             ->onDelete("cascade")
            //             ->onUpdate("cascade");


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
        Schema::dropIfExists('repartition_couts');
    }
}
