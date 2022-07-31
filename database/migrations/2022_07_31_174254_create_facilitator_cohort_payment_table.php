<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFacilitatorCohortPaymentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('facilitator_cohort_payment', function (Blueprint $table) {
            
                $table->increments('f_c_p_id');
               $table->integer('f_c_a_id');
            $table->integer('facilitator_id');
            $table->integer('cohort_id');
            $table->integer('package_id');
            $table->double('amount');
            $table->text('ref_id');
            $table->string('status');
            $table->integer('by');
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
        Schema::dropIfExists('facilitator_cohort_payment');
    }
}
