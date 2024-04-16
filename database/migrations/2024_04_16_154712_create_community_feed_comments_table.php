<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCommunityFeedCommentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('community_feed_comments', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('feed_id');
            $table->integer('feed_creator_id');
            $table->integer('comment_by_id');
            $table->text('comment');
            $table->integer('comment_parent_id')->nullable();
            $table->string('status');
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
        Schema::dropIfExists('community_feed_comments');
    }
}