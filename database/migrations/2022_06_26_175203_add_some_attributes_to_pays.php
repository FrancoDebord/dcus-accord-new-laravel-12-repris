<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSomeAttributesToPays extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pays', function (Blueprint $table) {
            //

            $table->string("code_iso")->nullable()->after("code_indicatif");
            $table->string("alpha2")->nullable()->after("code_indicatif");
            $table->string("alpha3")->nullable()->after("code_indicatif");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pays', function (Blueprint $table) {
            

            $table->dropColumn(["code_iso","alpha2","alpha3"]);
        });
    }
}
