<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTaskTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('task', function (Blueprint $table) {
            $table->increments('task_id');
            $table->text('task_unique_code');
            $table->integer('task_cat_id');
            $table->integer('task_order_detail_id');
            $table->integer('task_admin_id');
            $table->text('task_desc');
            $table->integer('task_assigned_by');
            $table->date('task_assigned_date');
            $table->string('task_admin_status');
            $table->string('task_status');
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
        Schema::dropIfExists('task');
    }
}
