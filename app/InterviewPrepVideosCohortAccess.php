<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InterviewPrepVideosCohortAccess extends Model
{
    //Table Name
    protected $table = 'interviewprepvideos_cohort_access';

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



    public function preps()
    {
       return $this->belongsTo(InterviewPrepVideos::class, 'prep_video_id');
    }



    






}
