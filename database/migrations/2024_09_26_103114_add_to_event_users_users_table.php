<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddToEventUsersUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('event_users', function (Blueprint $table) {
            $table->string('tech_experience')->nullable()->after('country');
            $table->string('take_through')->nullable()->after('tech_experience');
            $table->string('brint_interest')->nullable()->after('take_through');
            $table->string('training_interest')->nullable()->after('brint_interest');
            $table->string('attended_previous_webinar')->nullable()->after('training_interest');
            $table->string('receive_webinar_recording_link')->nullable()->after('attended_previous_webinar');
            $table->string('hear_about_us')->nullable()->after('receive_webinar_recording_link');
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('event_users', function (Blueprint $table) {
              $table->dropColumn('tech_experience');
              $table->dropColumn('take_through');
              $table->dropColumn('brint_interest');
              $table->dropColumn('training_interest');
              $table->dropColumn('attended_previous_webinar');
              $table->dropColumn('receive_webinar_recording_link');
              $table->dropColumn('hear_about_us');
              
        });
    }
}
