<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEnseignantsInternationauxTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enseignants_internationaux', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();

            $table->string("nom");
            $table->string("prenom");
            $table->date("date_naissance");
            $table->enum("sexe",["M","F"]);
            $table->string("email")->nullable();
            $table->string("telephone")->nullable();
            $table->string("lieu_naissance")->nullable();

            $table->integer("ecole_id")->unsigned()->index();
            $table->foreign("ecole_id")
                        ->references("id")
                        ->on("structure_affiliee_partenaires")
                        ->onDelete("cascade")
                        ->onUpdate("cascade");


            $table->integer("pays_id")->unsigned()->index();
            $table->foreign("pays_id")
                        ->references("id")
                        ->on("pays")
                        ->onDelete("cascade")
                        ->onUpdate("cascade");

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
        Schema::dropIfExists('enseignants_internationaux');
    }
}
