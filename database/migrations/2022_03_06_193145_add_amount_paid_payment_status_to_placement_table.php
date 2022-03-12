<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddAmountPaidPaymentStatusToPlacementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('placement', function (Blueprint $table) {
            $table->string('amount')->default('1800')->after('placement_status');
            $table->string('paid')->after('amount');
            $table->string('payment_status')->default('pending')->after('paid');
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
            $table->dropColumn('amount');
            $table->dropColumn('paid');
            $table->dropColumn('payment_status');
        });
    }
}
