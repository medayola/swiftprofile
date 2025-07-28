<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInteviewprepvideosViewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inteviewprepvideos_views', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->integer('prep_video_id');
            $table->integer('cohort_id');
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
        Schema::dropIfExists('inteviewprepvideos_views');
    }
}
