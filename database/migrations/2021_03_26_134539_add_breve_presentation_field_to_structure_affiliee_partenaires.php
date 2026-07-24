<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBrevePresentationFieldToStructureAffilieePartenaires extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('structure_affiliee_partenaires', function (Blueprint $table) {
            //

            $table->text("breve_presentation")->nullable()->after("sigle");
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
            //

            $table->dropColumn("breve_presentation");
        });
    }
}
