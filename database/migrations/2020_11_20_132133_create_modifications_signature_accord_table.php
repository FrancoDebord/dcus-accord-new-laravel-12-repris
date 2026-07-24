<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateModificationsSignatureAccordTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('modification_signature_accords', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();

            $table->integer("accord_id")->unsigned()->index();
            $table->foreign("accord_id")
                        ->references("id")
                        ->on("accord_cooperations")
                        ->onDelete("cascade")
                        ->onUpdate("cascade");


            $table->dateTime("date_session_accord")->default(Carbon::now());
            $table->longText("description_modification_accord")->nullable();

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
        Schema::dropIfExists('modification_signature_accords');
    }
}
