<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAfficherToPartenaires extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('partenaires', function (Blueprint $table) {
            //

            $table->tinyInteger("afficher")->default(1)
            ->after("agree")
            ->comment("Savoir si on doit afficher ce partenaire. Afin de  filtrer un peu la liste des anciens partenaires à afficher");

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('partenaires', function (Blueprint $table) {
            //
            $table->dropColumn("afficher");
        });
    }
}
