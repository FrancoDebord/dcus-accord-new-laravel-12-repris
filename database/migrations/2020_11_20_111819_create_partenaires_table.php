<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePartenairesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('partenaires', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string("intitule");
            $table->string("slug")->nullable();
            $table->string("tel")->nullable();
            $table->string("bp")->nullable();
            $table->string("sigle");
            $table->string("type_partenaire")->default("Université");

            $table->enum("categorie_partenaire",[
                "bilatéral","multi-latéral"
            ]);
            $table->enum("statut",["publique","privée","étrangère"])->default("publique");
            $table->string("email")->nullable();

            $table->integer("pays_id")->unsigned()->index();
            $table->foreign("pays_id")
                        ->references("id")
                        ->on("pays")
                        ->onDelete("cascade")
                        ->onUpdate("cascade");


        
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
        Schema::dropIfExists('partenaires');
    }
}
