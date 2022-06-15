<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Calender extends Model
{
                 //Table Name
    protected $table = 'calender';

    //primary key
    public $primaryKey = 'calender_id';

    //TImestamps
    public $timestamps = true;



     public function badges()
    {
        return $this->hasMany('App\Badge', 'badge_cohort_id');
    }


      public function times()
    {
        return $this->hasMany('App\CalenderTime', 'time_c_id' ,'calender_id');
    }

       public function group()
    {
        return $this->hasMany('App\BrintReg', 'b_calender_id' ,'calender_id');
    }


  public function videos()
    {
        return $this->hasMany('App\BrintVideo', 'b_v_calender_id' ,'calender_id');
    }


public function fca()
    {
        return $this->hasOne('App\FCA', 'cohort_id');
    }



}
