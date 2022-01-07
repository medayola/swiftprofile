<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBrintUploadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('brint_uploads', function (Blueprint $table) {
            $table->increments('brint_upload_id');
            $table->integer('user_id');
            $table->integer('p_id');
            $table->text('order_id');
            $table->text('file_name');
            $table->text('desc');
            $table->string('status');
            $table->string('uploader');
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
        Schema::dropIfExists('brint_uploads');
    }
}
