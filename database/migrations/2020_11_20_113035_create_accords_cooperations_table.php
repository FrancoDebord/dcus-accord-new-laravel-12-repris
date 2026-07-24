<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAccordsCooperationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('accord_cooperations', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string("intitule");
            $table->string("slug");
            $table->string("reference_accord");
            $table->longText("resume_accord")->nullable();
            $table->longText("description_complete_accord")->nullable();

            $table->integer("partenaire_beninois_id")->unsigned()->index();
            $table->foreign("partenaire_beninois_id")
                        ->references("id")
                        ->on("partenaires")
                        ->onDelete("cascade")
                        ->onUpdate("cascade");


                        // $table->integer("partenaire_a")->unsigned()->index();
                        // $table->foreign("partenaire_a")
                        //             ->references("id")
                        //             ->on("partenaires")
                        //           ->onDelete("cascade")
                        //             ->onUpdate("cascade");

                        //             $table->string("type_partenaire_a");

                        //             $table->integer("partenaire_b")->unsigned()->index();
                        // $table->foreign("partenaire_b")
                        //             ->references("id")
                        //             ->on("partenaires")
                        //             ->onDelete("cascade")
                        //             ->onUpdate("cascade");

                        //             $table->string("type_partenaire_b");

                        //             $table->integer("partenaire_c")->unsigned()->index();
                        //             $table->foreign("partenaire_c")
                        //                         ->references("id")
                        //                         ->on("partenaires")
                        //                         ->onDelete("cascade")
                        //                         ->onUpdate("cascade");

                        //                         $table->string("type_partenaire_c");

                        // $table->integer("partenaire_d")->unsigned()->index();
                        // $table->foreign("partenaire_d")
                        //             ->references("id")
                        //             ->on("partenaires")
                        //             ->onDelete("cascade")
                        //             ->onUpdate("cascade");

                        //             $table->string("type_partenaire_d");


                                    // $table->integer("etablissement_cible")->unsigned()->index();
                                    // $table->foreign("etablissement_cible")
                                    //             ->references("id")
                                    //             ->on("structure_affiliee_partenaires")
                                    //             ->onDelete("cascade")
                                    //             ->onUpdate("cascade");
                                                
                                                
                                                // $table->dateTime("date_signature");
                                                
                                                // $table->foreignId("nature_accord_id");
                                                // $table->foreign("nature_accord_id")
                                                //             ->references("id")
                                                //             ->on("natures_accords")
                                                //             ->onDelete("cascade")
                                                //             ->onUpdate("cascade");

                                                $table->string("domaine");
                                                // $table->enum("domaine",["formation","développement","échanges","diplômes"]);
                                                $table->enum("type_accord",["publique","privée","étrangère"])->default("publique");
                                                $table->string("document")->nullable();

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
        Schema::dropIfExists('accord_cooperations');
    }
}
