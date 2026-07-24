<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddActiveFieldToSecteurActiviteProjetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('secteur_activite_projets', function (Blueprint $table) {
            //

            $table->enum("active",["oui","non"])->default("oui")->after("intitule_secteur");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('secteur_activite_projets', function (Blueprint $table) {
            //

            $table->dropColumn("active");
        });
    }
}
