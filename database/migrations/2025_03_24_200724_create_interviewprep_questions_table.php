<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInterviewprepQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('interviewprep_questions', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('prep_id');
            $table->integer('section_id');
            $table->integer('package_id');
            $table->text('question');
            $table->string('status');
            $table->string('tags')->nullable();
            $table->integer('created_by');
            $table->string('points')->nullable();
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
        Schema::dropIfExists('interviewprep_questions');
    }
}
