<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFacilitatorCohortAssignTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('facilitator_cohort_assign', function (Blueprint $table) {
            $table->increments('f_c_a_id');
            $table->integer('facilitator_id');
            $table->integer('cohort_id');
            $table->integer('package_id');
            $table->integer('assigned_by');
            $table->double('amount');
            $table->double('paid');
            $table->string('currency');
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
        Schema::dropIfExists('facilitator_cohort_assign');
    }
}
