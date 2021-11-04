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
}
