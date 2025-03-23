<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddToCaTimeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('calender_time', function (Blueprint $table) {
               $table->string('day_name')->after('ending_time');
                  $table->string('day_abbr_name')->after('day_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('calender_time', function (Blueprint $table) {
            $table->dropColumn('day_name');
            $table->dropColumn('day_abbr_name');
        });
    }
}
