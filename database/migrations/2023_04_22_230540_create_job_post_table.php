<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateJobPostTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('job_post', function (Blueprint $table) {
            $table->increments('job_post_id');
            $table->integer('job_cat_id');
            $table->integer('job_comp_id');
            $table->text('job_title');
            $table->text('details');
            $table->string('vacancy');
            $table->string('job_type');
            $table->text('location');
            $table->string('due_date');
            $table->string('salary');
            $table->string('gender');
            $table->string('Exp');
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
        Schema::dropIfExists('job_post');
    }
}