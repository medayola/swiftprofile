<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSurveyFormTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('survey_form', function (Blueprint $table) {
            $table->increments('survey_form_id');
            $table->integer('cohort_id');
            $table->integer('user_id');
            $table->string('week');
            $table->string('rate');
            $table->text('comment');
            $table->string('hear');
            $table->text('url_link');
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
        Schema::dropIfExists('survey_form');
    }
}
