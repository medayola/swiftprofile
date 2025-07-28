<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInterviewprepvideosCohortAccessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('interviewprepvideos_cohort_access', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('prep_video_id');
            $table->integer('package_id');
            $table->integer('cohort_id');
            $table->integer('granted_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('interviewprepvideos_cohort_access');
    }
}
