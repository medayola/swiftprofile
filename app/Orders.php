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





public function details()
    {
        return $this->hasMany('App\OrderDetails', 'detail_order_id' ,'order_unique_id');
    }



    public function access()
    {
        return $this->hasMany('App\BrintAccess', 'b_a_order_id' ,'order_unique_id');
    }







}
