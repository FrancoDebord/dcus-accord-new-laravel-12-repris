<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEtablissementsCiblesAccordCooperationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('etabl_cibles_accords', function (Blueprint $table) {
            $table->id();

            $table->foreignId("accord_cooperation_id");
            $table->foreignId("partenaire_id")->nullable();
            $table->foreignId("structure_affiliee_partenaire_id");
            // $table->foreign("etablissement_cible")
            // ->references("id")
            // ->on("structure_affiliee_partenaires")
            // ->onDelete("cascade")
            // ->onUpdate("cascade");
            
            $table->string("appellation")->nullable(); //nom generique à mettre quand etablissement_cible serait egal à 0
            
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
        Schema::dropIfExists('etabl_cibles_accords');
    }
}
