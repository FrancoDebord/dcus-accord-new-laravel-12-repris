<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserTypeToUser extends Migration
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

            $table->enum("user_type",["simple","admin_creator","super_admin"])->default("simple");

            //simple ==> simple utilisateur, ne pouvant que voir, consulter les choses
            //admin_creator ==> utilisateur admin pouvant créer des ressources mais ne pouvons jamais les modifier ni les supprimer
            //super_admin ==> administrateur général, qui peut tout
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

            $table->dropColumn("user_type");
        });
    }
}
