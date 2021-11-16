<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCourseOverviewTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('course_overview', function (Blueprint $table) {
            $table->increments('course_overview_id');
            $table->integer('package_id');
            $table->text('file_name');
            $table->string('duration');
            $table->text('course_overview');
            $table->text('training_prere');
            $table->text('training_format');
            $table->text('course_content');
            $table->text('learning_outcome');
            $table->text('potential_job');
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
        Schema::dropIfExists('course_overview');
    }
}
