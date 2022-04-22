<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePlacementCouponTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('placement_coupon', function (Blueprint $table) {
            $table->increments('placement_coupon_id');
            $table->text('code');
            $table->integer('percentage');
            $table->string('usage');
            $table->string('user_id');
            $table->text('placement_id');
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
        Schema::dropIfExists('placement_coupon');
    }
}
