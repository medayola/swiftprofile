<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBrintAccessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('brint_access', function (Blueprint $table) {
            $table->increments('brint_access_id');
            $table->integer('b_a_user_id');
            $table->integer('b_a_p_id');
            $table->integer('b_a_c_id');
            $table->text('b_a_order_id');
            $table->integer('b_a_b_v_id');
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
        Schema::dropIfExists('brint_access');
    }
}
