<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePartenairesBesoinsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('partenaires_besoins', function (Blueprint $table) {
            $table->id();

            $table->foreignId("infos_besoin_id");
            $table->unsignedBigInteger("partenaire_id")->index();

            $table->enum("type_partenaire",["partenaire","structure_affiliee_partenaire"])->default("partenaire");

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
        Schema::dropIfExists('partenaires_besoins');
    }
}
