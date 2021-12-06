<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBrintRegTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('brint_reg', function (Blueprint $table) {
            $table->increments('brint_reg_id');
            $table->integer('b_p_id');
            $table->integer('b_c_id');
            $table->text('b_order_id');
            $table->integer('b_calender_id');
            $table->integer('b_time_id');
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
        Schema::dropIfExists('brint_reg');
    }
}
