<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddByTextToBrintVideosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('brint_videos', function (Blueprint $table) {
            $table->string('by_text')->after('brint_video_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('brint_videos', function (Blueprint $table) {
            $table->dropColumn('by_text');
        });
    }
}
