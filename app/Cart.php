<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    
                //Table Name
    protected $table = 'cart';

    //primary key
    public $primaryKey = 'cart_id';

    //TImestamps
    public $timestamps = true;
}
