<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUniversiteAndPorteeFieldsToUsers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            //

            $table->integer("universite_id")->index()->after("user_type");
            $table->enum("portee_vue",["universite","tout"])
            ->after("universite_id")
            ->comment("Les informaations qu'il peut voir. Est-ce seulement ce qui est dans son université ou toute la base de données...");

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            //

            $table->dropColumn(["universite_id","portee_vue"]);
        });
    }
}
