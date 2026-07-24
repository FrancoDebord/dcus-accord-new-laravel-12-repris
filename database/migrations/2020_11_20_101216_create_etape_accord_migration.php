<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEtapeAccordMigration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('etape_accords', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string("intitule");
            $table->enum("type_information_additionnelle",[
                "oui_non",
                "date",
                "text",
                "néant"
            ]);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('etape_accords');
    }
}
