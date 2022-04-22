<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PlacementCoupon extends Model
{
                     //Table Name
    protected $table = 'placement_coupon';

    //primary key
    public $primaryKey = 'placement_coupon_id';

    //TImestamps
    public $timestamps = true;


       public function coupon_user()
    {
        return $this->hasMany('App\User', 'id' ,'user_id');
    }

    public function coupon_order()
    {
        return $this->hasMany('App\Placement', 'coupon' ,'code');
    }



}
