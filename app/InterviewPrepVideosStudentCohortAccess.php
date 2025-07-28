<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InterviewPrepVideosStudentCohortAccess extends Model
{
    //Table Name
    protected $table = 'interviewprepvideo_studentcohortaccess';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;




    public function package()
    {
        return $this->hasOne('App\Packages', 'package_id', 'package_id');
    }

    public function prep()
    {
        return $this->hasOne('App\InterviewPrepVideos', 'id', 'prep_video_id');
    }

     public function cohort()
    {
        return $this->hasOne('App\Calender', 'calender_id', 'cohort_id');
    }
}
