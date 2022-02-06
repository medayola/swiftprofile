<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCalenderToBrintVideosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('brint_videos', function (Blueprint $table) {
            $table->string('b_v_calender_id')->after('b_v_p_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('brint_videos', function (Blueprint $table) {
             $table->dropColumn('b_v_calender_id');
        });
    }
}
