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
        return $this->hasMany('App\brintReg', 'b_p_id','detail_p_id');
    }





}
