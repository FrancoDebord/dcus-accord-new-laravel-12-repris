<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStructuresAffilieesPartenairesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('structure_affiliee_partenaires', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string("nom_structure");
            $table->string("slug");
            $table->string("tel")->nullable();
            $table->string("email")->nullable();
            $table->string("bp")->nullable();
            $table->string("sigle")->nullable();

            $table->integer("partenaire_id")->unsigned()->index();
            // $table->foreign("partenaire_id")
            //             ->references("id")
            //             ->on("partenaires")
            //             ->onDelete("cascade")
            //             ->onUpdate("cascade");

            $table->enum("agree",["oui","non"])->default("oui");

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
        Schema::dropIfExists('structure_affiliee_partenaires');
    }
}
