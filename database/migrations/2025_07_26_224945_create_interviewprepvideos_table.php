<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInterviewprepvideosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('interviewprepvideos', function (Blueprint $table) {
            $table->increments('id');
            $table->text('title');
            $table->string('status');
            $table->integer('package_id');
            $table->text('cover');
            $table->text('video_link');
            $table->string('sort');
            $table->integer('created_by');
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
        Schema::dropIfExists('interviewprepvideos');
    }
}
