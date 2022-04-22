<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCoupColsToPlacementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('placement', function (Blueprint $table) {
            $table->string('coupon')->after('payment_status');
            $table->string('coupon_percentage')->after('coupon');
            $table->string('coupon_amount')->after('coupon_percentage')->default('0');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('placement', function (Blueprint $table) {
            
            $table->dropColumn('coupon');
            $table->dropColumn('coupon_percentage');
            $table->dropColumn('coupon_amount');
        });
    }
}
