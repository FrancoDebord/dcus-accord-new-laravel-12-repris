<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNbvuesNbdownloadToAccordCooperation extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('accord_cooperations', function (Blueprint $table) {
            
            $table->integer("nb_vues")->default(0)->after("document");
            $table->integer("nb_download")->default(0)->after("document");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('accord_cooperations', function (Blueprint $table) {
            $table->dropColumn("nb_vues");
            $table->dropColumn("nb_download");
        });
    }
}
