<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddStartDateEndDateContactToPlacementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('placement', function (Blueprint $table) {
            $table->string('starting_date')->after('course');
            $table->string('ending_date')->after('starting_date');
            $table->string('contact_number')->after('second_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('placement', function (Blueprint $table) {
            $table->dropColumn('starting_date');
            $table->dropColumn('ending_date');
            $table->dropColumn('contact_number');
        });
    }
}
