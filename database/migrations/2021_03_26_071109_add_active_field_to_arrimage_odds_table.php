<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddActiveFieldToArrimageOddsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('arrimage_odds', function (Blueprint $table) {
            //
            $table->enum("active",["oui","non"])->default("oui")->after("intitule_objectif");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('arrimage_odds', function (Blueprint $table) {
            //

            $table->dropColumn("active");
        });
    }
}
