<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSixFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('other_names')->after('country_name')->nullable();
            $table->string('city')->after('other_names')->nullable();
            $table->text('bio')->after('city')->nullable();
            $table->string('portfolio')->after('bio')->nullable();
            $table->string('linkedin')->after('portfolio')->nullable();
            $table->string('twitter')->after('linkedin')->nullable();
            $table->string('instagram')->after('twitter')->nullable();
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

            $table->dropColumn('other_names');
            $table->dropColumn('city');
            $table->dropColumn('bio');
            $table->dropColumn('portfolio');
            $table->dropColumn('linkedin');
            $table->dropColumn('twitter');
            $table->dropColumn('instagram');
        });
    }
}