<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddToReferralBonusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('referral_bonus', function (Blueprint $table) {
             $table->integer('user_notify')->after('referred_by');
            $table->string('admin_notify')->after('user_notify');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('referral_bonus', function (Blueprint $table) {
            $table->dropColumn('user_notify');
            $table->dropColumn('admin_notify');
        });
    }
}
