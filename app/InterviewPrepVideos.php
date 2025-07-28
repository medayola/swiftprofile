<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InterviewPrepVideos extends Model
{
    //Table Name
    protected $table = 'interviewprepvideos';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;




    public function package()
    {
        return $this->hasOne('App\Packages', 'package_id', 'package_id');
    }


public function user_access()
    {
        return $this->hasOne('App\InterviewPrepVideosStudentCohortAccess', 'prep_video_id', 'id');
    }


    public function views()
    {
        return $this->hasMany('App\InterviewPrepvideosViews', 'prep_video_id', 'id');
    }
    
}
