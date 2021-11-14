<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PaymentSystem extends Model
{
                 //Table Name
    protected $table = 'payment_system';

    //primary key
    public $primaryKey = 'payment_system_id';

    //TImestamps
    public $timestamps = true;
}
