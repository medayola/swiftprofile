<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
                    //Table Name
    protected $table = 'coupon';

    //primary key
    public $primaryKey = 'coupon_id';

    //TImestamps
    public $timestamps = true;


    public function coupon_user()
    {
        return $this->hasMany('App\User', 'id' ,'user_id');
    }

    public function coupon_order()
    {
        return $this->hasMany('App\Orders', 'coupon' ,'code');
    }

}
