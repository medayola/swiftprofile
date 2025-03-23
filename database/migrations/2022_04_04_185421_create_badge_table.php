<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBadgeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('badge', function (Blueprint $table) {
            $table->increments('badge_id');
            $table->integer('badge_user_id');
            $table->integer('badge_p_id');
            $table->integer('badge_cohort_id');
            $table->text('cover_image');
            $table->text('cert');
            $table->integer('by');
            $table->integer('badge_status');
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
        Schema::dropIfExists('badge');
    }
}
