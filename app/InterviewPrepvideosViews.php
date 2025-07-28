<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InterviewPrepvideosViews extends Model
{
    //Table Name
    protected $table = 'inteviewprepvideos_views';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;



    public function user()
    {
        return $this->hasOne('App\User', 'id', 'user_id');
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
