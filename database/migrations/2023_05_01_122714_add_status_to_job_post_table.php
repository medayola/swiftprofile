<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddStatusToJobPostTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('job_post', function (Blueprint $table) {
            $table->string('job_post_status')->after('Exp');
            $table->integer('admin_id')->after('job_post_status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('job_post', function (Blueprint $table) {
            $table->dropColumn('job_post_status');
            $table->dropColumn('admin_id');
        });
    }
}