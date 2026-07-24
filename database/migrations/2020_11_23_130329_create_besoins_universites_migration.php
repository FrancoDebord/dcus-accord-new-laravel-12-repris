<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBesoinsUniversitesMigration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('besoins_universites', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();

            $table->string("domaine_formation")->nullable();
            $table->string("domaine_recherche")->nullable();
            $table->string("domaine_ntic")->nullable();
            $table->string("universites_beninoises")->nullable();
            $table->string("autres_universites_beninoises")->nullable();
            $table->string("universites_africaines")->nullable();
            $table->string("universites_americaines")->nullable();
            $table->string("universites_europennes")->nullable();
            $table->string("universites_japonaises")->nullable();
            $table->string("universites_chinoises")->nullable();
            $table->string("autres_universites_asiatiques")->nullable();
            $table->string("institutions_non_universitaires")->nullable();
            $table->string("avis_domaines_prioritaires_cooperation")->nullable();
            $table->string("actions_majeures_entreprendre")->nullable();


            $table->foreignId("partenaire_id");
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
        Schema::dropIfExists('besoins_universites');
    }
}
