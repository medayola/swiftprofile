<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePlacementFileUploadTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('placement_file_upload', function (Blueprint $table) {
            $table->increments('placement_file_upload_id');
            $table->integer('user_id');
            $table->text('placement_id');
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
        Schema::dropIfExists('placement_file_upload');
    }
}
