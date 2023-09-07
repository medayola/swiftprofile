<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OrderDetails extends Model
{
    protected $table = 'order_details';

    //primary key
    public $primaryKey = 'order_detail_id';

    //TImestamps
    public $timestamps = true;

    public function brintRegs()
    {
        return $this->hasMany('App\BrintReg', 'b_p_id', 'detail_p_id');
    }

    public function s_access()
    {
        return $this->hasMany('App\SingleAccess', 's_a_p_id', 'detail_p_id');
    }


    public function task()
    {
        return $this->hasOne('App\Task', 'task_order_detail_id');
    }


    public function package()
    {
        return $this->hasOne('App\Packages', 'package_id', 'detail_p_id');
    }

    public function cert()
    {
        return $this->hasOne('App\Cert', 'package_id', 'detail_p_id');
    }
}