<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaysInstitutionToAccordCadre extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('accord_cadres', function (Blueprint $table) {
            //

            $table->integer("pays_id_accord_cadre")->index()->after("resume_accord_cadre");
            $table->integer("institution_id_accord_cadre")->index()->after("resume_accord_cadre");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('accord_cadres', function (Blueprint $table) {
            //

            $table->dropColumn(["pays_id_accord_cadre","institution_id_accord_cadre"]);
        });
    }
}
