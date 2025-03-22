<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InterviewPrepCourse extends Model
{
    //Table Name
    protected $table = 'interviewprep_courses';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;


    public function package()
    {
        return $this->hasOne('App\Packages', 'package_id', 'package_id');
    }
}
