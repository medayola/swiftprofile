<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PlacementCart extends Model
{
                  //Table Name
    protected $table = 'placement_cart';

    //primary key
    public $primaryKey = 'placement_cart_id';

    //TImestamps
    public $timestamps = true;
}
