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
        return $this->hasMany('App\CalenderTime', 'time_c_id', 'calender_id');
    }

    public function group()
    {
        return $this->hasMany('App\BrintReg', 'b_calender_id', 'calender_id');
    }


    public function videos()
    {
        return $this->hasMany('App\BrintVideo', 'b_v_calender_id', 'calender_id');
    }


    public function fca()
    {
        return $this->hasOne('App\FCA', 'cohort_id');
    }


    public function package()
    {
        return $this->hasOne('App\Packages', 'package_id', 'c_p_id');
    }


     public function prep_access()
    {
        return $this->hasOne('App\InterviewPrepVideosCohortAccess', 'cohort_id', 'calender_id');
    }




    public function pendingFreeRegs()
    {
        return $this->hasMany('App\FreeBrint', 'calender_id') // Foreign key on the FreeBrint table
            ->where('status', 'PENDING'); // Condition applied
    }


    public function approvedFreeRegs()
    {
        return $this->hasMany('App\FreeBrint', 'calender_id') // Foreign key on the FreeBrint table
            ->where('status', 'APPROVED'); // Condition applied
    }


    public function declinedFreeRegs()
    {
        return $this->hasMany('App\FreeBrint', 'calender_id') // Foreign key on the FreeBrint table
            ->where('status', 'DECLINED'); // Condition applied
    }


    public function freeRegs()
    {
        return $this->hasMany('App\FreeBrint', 'calender_id');
    }


    public function interviewprepAccess()
    {
        return $this->hasOne('App\InterviewPrepCohortAccess', 'calender_id', 'calender_id');
    }

    public function students()
    {
        return $this->hasMany('App\BrintReg', 'b_calender_id', 'calender_id');
    }
}
