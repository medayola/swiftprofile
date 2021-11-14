<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAdminUploadFileTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admin_upload_file', function (Blueprint $table) {
            $table->increments('admin_upload_file_id');
             $table->integer('user_id');
            $table->integer('cat_id');
            $table->text('order_id');
            $table->text('file_name');
            $table->text('desc');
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
        Schema::dropIfExists('admin_upload_file');
    }
}
