<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddActiveFieldToPiliersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('piliers', function (Blueprint $table) {
            //
            $table->enum("active",["oui","non"])->default("oui")->after("intitule_pilier");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('piliers', function (Blueprint $table) {
            //

            $table->dropColumn("active");
        });
    }
}
