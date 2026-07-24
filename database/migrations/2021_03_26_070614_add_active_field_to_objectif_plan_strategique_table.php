<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddActiveFieldToObjectifPlanStrategiqueTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('objectif_plan_strategique_structures', function (Blueprint $table) {
            //

            $table->enum("active",["oui","non"])->default("oui")->after("intitule");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('objectif_plan_strategique_structures', function (Blueprint $table) {
            //

            $table->dropColumn("active");
        });
    }
}
