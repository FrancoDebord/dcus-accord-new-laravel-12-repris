<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccordsCooperationPartenairesRelationshipTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('accord_cooperation_partenaire_relationships', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();

            $table->foreignId("partenaire_id");
            $table->foreignId("accord_cooperation_id");
            $table->string("type_partenaire_accord");
            $table->dateTime("date_signature")->default(Carbon::now());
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
        Schema::dropIfExists('accord_cooperation_partenaire_relationships');
    }
}
