<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddActiveFieldToArrimagePndsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('arrimage_pnds', function (Blueprint $table) {
            //

            $table->enum("active",["oui","non"])->default("oui")->after("intitule_pnd");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('arrimage_pnds', function (Blueprint $table) {
            //

            $table->dropColumn("active");
        });
    }
}
