<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddToInterviewprepCohortStudentAccessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('interviewprep_cohort_student_access', function (Blueprint $table) {
            $table->text('order_id')->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('interviewprep_cohort_student_access', function (Blueprint $table) {
            $table->dropColumn('order_id');
        });
    }
}
