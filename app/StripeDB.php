<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class StripeDB extends Model
{
          //Table Name
    protected $table = 'stripe_db';

    //primary key
    public $primaryKey = 'stripe_db_id';

    //TImestamps
    public $timestamps = true;
}
