<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddToAltTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('alt_video_access', function (Blueprint $table) {
            $table->string('b_a_a_b_v_id')->after('b_a_a_p_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('alt_video_access', function (Blueprint $table) {
            $table->dropColumn('b_a_a_b_v_id');
        });
    }
}
