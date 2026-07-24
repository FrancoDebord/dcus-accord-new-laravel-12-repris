<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDatePremiereSignatureFieldToAccordCooperation extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('accord_cooperations', function (Blueprint $table) {
            //

            $table->date("date_premiere_signature_accord")->default(Carbon::now())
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


            $table->dropColumn("date_premiere_signature_accord");
        });
    }
}
