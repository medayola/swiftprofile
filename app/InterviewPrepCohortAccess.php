<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InterviewPrepCohortAccess extends Model
{
    //Table Name
    protected $table = 'interviewprep_cohort_access';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;
    //
}
