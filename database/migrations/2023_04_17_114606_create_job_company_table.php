<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateJobCompanyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('job_company', function (Blueprint $table) {
            $table->increments('job_company_id');
            $table->string('company_name');
            $table->text('logo');
            $table->integer('cat_id');
            $table->string('location');
            $table->string('phone_no');
            $table->text('website_url');
            $table->string('email');
            $table->text('facebook');
            $table->text('instagram');
            $table->text('linkedin');
            $table->text('twitter');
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
        Schema::dropIfExists('job_company');
    }
}