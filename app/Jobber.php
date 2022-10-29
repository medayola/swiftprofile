<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Jobber extends Model
{
    protected $table = 'jobbers';

    //primary key
    public $primaryKey = 'jobber_id';

    //TImestamps
    public $timestamps = true;

    public function user()
    {
        return $this->hasOne('App\User', 'id', 'user_id');
    }

    public function order()
    {
        return $this->hasOne('App\Orders', 'order_unique_id', 'order_id');
    }

    public function cohort()
    {
        return $this->hasOne('App\Calender', 'calender_id', 'cohort_id');
    }

    public function package()
    {
        return $this->hasOne('App\Packages', 'package_id', 'package_id');
    }
}