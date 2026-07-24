<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBeneficiairesProjetsMigration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('beneficiaires_projets', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();

            // $table->foreignId("projet_id")->constrained();
            // $table->foreign("projet_id")
            //             ->references("id")
            //             ->on("projets")
            //             ->onDelete("cascade")
            //             ->onUpdate("cascade");

                        $table->foreignId("partenaire_id");
                        // $table->foreign("partenaire_id")
                        //             ->references("id")
                        //             ->on("partenaires")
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
        Schema::dropIfExists('beneficiaires_projets');
    }
}
