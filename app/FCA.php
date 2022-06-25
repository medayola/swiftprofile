<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FCA extends Model
{
             //Table Name
    protected $table = 'facilitator_cohort_assign';

    //primary key
    public $primaryKey = 'f_c_a_id';

    //TImestamps
    public $timestamps = true;




    public function package()
    {
        return $this->hasOne('App\Packages', 'package_id','package_id');
    }


    public function facilitator()
    {
        return $this->hasOne('App\Facilitator', 'id','facilitator_id');
    }


     public function cohort()
    {
        return $this->hasOne('App\Calender', 'calender_id','cohort_id');
    }

     public function reg()
    {
        return $this->hasMany('App\BrintReg', 'b_calender_id','cohort_id');
    }

      public function videos()
    {
        return $this->hasMany('App\BrintVideo', 'b_v_calender_id','cohort_id');
    }

      public function admin()
    {
        return $this->hasMany('App\CohortCoordinator', 'cohort_id','cohort_id');
    }



}
