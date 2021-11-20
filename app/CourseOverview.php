<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CourseOverview extends Model
{
             //Table Name
    protected $table = 'course_overview';

    //primary key
    public $primaryKey = 'course_overview_id';

    //TImestamps
    public $timestamps = true;
}
