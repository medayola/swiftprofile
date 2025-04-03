<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    protected $table = 'orders';

    //primary key
    public $primaryKey = 'order_id';

    //TImestamps
    public $timestamps = true;





    public function usercohort()
    {
        return $this->hasOne('App\BrintReg', 'b_order_id', 'order_unique_id');
    }

    public function reg()
    {
        return $this->hasOne('App\BrintReg', 'b_order_id', 'order_unique_id');
    }

    // public function reg()
    //     {
    //         return $this->hasOne('App\BrintReg', 'b_p_id' ,'package_id');
    //     }

    public function details()
    {
        return $this->hasMany('App\OrderDetails', 'detail_order_id', 'order_unique_id');
    }



    public function access()
    {
        return $this->hasMany('App\BrintAccess', 'b_a_order_id', 'order_unique_id');
    }

    public function jobber()
    {
        return $this->hasOne('App\Jobber', 'order_id', 'order_unique_id');
    }


    public function reminder()
    {
        return $this->hasOne('App\PaymentReminderDetails', 'order_id', 'order_unique_id');
    }

    public function cert()
    {
        return $this->hasOne('App\Cert', 'package_id', 'package_id');
    }

    public function user()
    {
        return $this->hasOne('App\User', 'id', 'order_user_id');
    }

    public function interviewprep()
    {
        return $this->hasOne('App\InterviewPrepCourse', 'package_id', 'package_id')->where('status', 'ACTIVE');
    }



    //
}
