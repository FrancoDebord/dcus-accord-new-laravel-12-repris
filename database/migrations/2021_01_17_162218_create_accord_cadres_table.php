<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccordCadresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('accord_cadres', function (Blueprint $table) {
            $table->id();

            $table->string("intitule_accord_cadre");
            $table->text("objectif_accord_cadre")->nullable();
            $table->text("resume_accord_cadre")->nullable();

            $table->integer("identifiant_partie");
            $table->enum("type_partie",["pays","institution"])->default("pays");
            $table->date("date_signature");
            $table->string("document")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('accord_cadres');
    }
}
