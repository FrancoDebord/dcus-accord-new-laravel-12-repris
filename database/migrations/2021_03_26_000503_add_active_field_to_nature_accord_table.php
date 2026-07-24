<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddActiveFieldToNatureAccordTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('nature_accords', function (Blueprint $table) {


            $table->enum("active",["oui","non"])->default("oui")->after("intitule_nature");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('nature_accords', function (Blueprint $table) {

            $table->dropColumn("active");
        });
    }
}
