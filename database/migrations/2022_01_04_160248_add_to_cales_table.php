<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddToCalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('calender', function (Blueprint $table) {
            $table->string('batch_name')->after('calender_id');
                  $table->integer('access')->after('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('calender', function (Blueprint $table) {
            $table->dropColumn('batch_name');
            $table->dropColumn('access');
        });
    }
}
