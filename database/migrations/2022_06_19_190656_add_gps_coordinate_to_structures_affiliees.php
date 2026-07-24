<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGpsCoordinateToStructuresAffiliees extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('structure_affiliee_partenaires', function (Blueprint $table) {
            
            $table->float("latitude_partenaire",30)->after("agree")->nullable();
            $table->float("longitude_partenaire",30)->after("agree")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('structure_affiliee_partenaires', function (Blueprint $table) {
            
            $table->dropColumn(["latitude_partenaire","longitude_partenaire"]);
        });
    }
}
