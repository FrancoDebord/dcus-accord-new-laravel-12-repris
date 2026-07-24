<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEtablissementPartenaireBeninoisFieldToAccordCooperationTable extends Migration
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

            $table->integer("etablissement_partenaire_beninois")->nullable()->after("partenaire_beninois_id");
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

            $table->dropColumn("etablissement_partenaire_beninois");
        });
    }
}
