<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFCAIdTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cohort_coordinators', function (Blueprint $table) {
            $table->integer('f_c_a_id')->after('cohort_coordinator_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cohort_coordinators', function (Blueprint $table) {
            $table->dropColumn('f_c_a_id');
        });
    }
}
