<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BrintReg extends Model
{


    //Table Name
    protected $table = 'brint_reg';

    //primary key
    public $primaryKey = 'brint_reg_id';

    //TImestamps
    public $timestamps = true;

    public function package()
    {
        return $this->hasOne('App\Packages', 'package_id', 'b_p_id');
    }

    public function calender()
    {
        return $this->hasOne('App\Calender', 'calender_id', 'b_calender_id');
    }

    public function order()
    {
        return $this->hasOne('App\Orders', 'order_unique_id', 'b_order_id');
    }

    public function interviewPrepAccess()
    {
        return $this->hasOne('App\InterviewPrepCohortStudentAccess', 'order_id', 'b_order_id');
    }

    public function interviewPrepCohortAccess()
    {
        return $this->hasOne('App\InterviewPrepCohortAccess', 'calender_id', 'b_calender_id');
    }


    public function prep_saved()
    {
        return $this->hasOne('App\InterviewPrepSavedData', 'brint_id', 'brint_reg_id');
    }



    public function prep_access()
    {
        return $this->hasOne('App\InterviewPrepVideosStudentCohortAccess', 'brint_reg_id', 'brint_reg_id');
    }


    //
}
