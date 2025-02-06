<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FreeBrint extends Model
{
     //Table Name
    protected $table = 'free_brint';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;


    public function user()
    {
        return $this->hasOne('App\User', 'id', 'user_id');
    }

    public function admin()
    {
        return $this->hasOne('App\Admin', 'id', 'admin_id');
    }

    public function calender()
    {
        return $this->hasOne('App\Calender', 'calender_id', 'calender_id');
    }

    public function package()
    {
        return $this->hasOne('App\Packages', 'package_id', 'package_id');
    }


}
