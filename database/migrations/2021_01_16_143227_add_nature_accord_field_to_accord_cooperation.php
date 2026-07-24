<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNatureAccordFieldToAccordCooperation extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('accord_cooperations', function (Blueprint $table) {
            
            $table->string("nature_accord")
            ->nullable()
            ->after("domaine");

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
            
            $table->dropColumn('nature_accord');
        });
    }
}
