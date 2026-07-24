<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePivotAccordsEtapesMigration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pivot_accord_etapes', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();


            $table->integer("accord_id")->unsigned()->index();
            $table->foreign("accord_id")
                        ->references("id")
                        ->on("accord_cooperations")
                        ->onDelete("cascade")
                        ->onUpdate("cascade");


            $table->foreignId("partenaire_id");
            $table->foreignId("etape_accord_id");
            // $table->foreign("etape_id")
            //             ->references("id")
            //             ->on("etape_accords")
            //             ->onDelete("cascade")
            //             ->onUpdate("cascade");

            $table->string("info")->nullable()->comment("L'information à cette étape.. Peut-être un oui ou non ou une date, etc.");
            $table->dateTime("date_etape_accord")->default(Carbon::now());
            $table->enum("active",["oui","non"])->default("oui")->comment("Pour savoir si cette etape est toujours d'actualité...");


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
        Schema::dropIfExists('pivot_accord_etapes');
    }
}
