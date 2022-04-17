<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
         //Table Name
    protected $table = 'task';

    //primary key
    public $primaryKey = 'task_id';

    //TImestamps
    public $timestamps = true;



    public function detail()
    {
        return $this->hasMany('App\OrderDetails', 'order_detail_id','task_order_detail_id');
    }


      public function cohort()
    {
        return $this->hasMany('App\OrderDetails', 'order_detail_id','task_order_detail_id');
    }




}
