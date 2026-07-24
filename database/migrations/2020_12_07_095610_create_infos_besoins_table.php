<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfosBesoinsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('infos_besoins', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger("demandeur_besoin")->index();
            $table->enum("type_demandeur",["partenaire","structure_affiliee_structure"])->default("structure_affiliee_structure");
            $table->longText("description_besoin")->nullable();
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
        Schema::dropIfExists('infos_besoins');
    }
}
