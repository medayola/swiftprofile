<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInterviewprepSavedDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('interviewprep_saved_data', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('brint_id');
            $table->integer('package_id');
            $table->integer('prep_id');
            $table->text('route');
            $table->integer('user_id');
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
        Schema::dropIfExists('interviewprep_saved_data');
    }
}
