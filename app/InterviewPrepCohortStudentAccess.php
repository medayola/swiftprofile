<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InterviewPrepCohortStudentAccess extends Model
{
    //Table Name
    protected $table = 'interviewprep_cohort_student_access';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;
    //
}
