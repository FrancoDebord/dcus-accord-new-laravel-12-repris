<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReferenceAccordCadreDansAccordCooperation extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('accord_cooperations', function (Blueprint $table) {
            
            $table->integer("reference_accord_cadre")->nullable()
            ->after("type_accord");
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
            //

            $table->dropColumn("reference_accord_cadre");
        });
    }
}
