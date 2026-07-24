<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddActiveFieldToOrganesTutelleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('organe_tutelles', function (Blueprint $table) {
            //

            $table->enum("active",["oui","non"])->default("oui")->after("intitule_organe");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('organe_tutelles', function (Blueprint $table) {
            //
            $table->dropColumn("active");
        });
    }
}
