<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Ads extends Model
{
                //Table Name
    protected $table = 'ads';

    //primary key
    public $primaryKey = 'ads_id';

    //TImestamps
    public $timestamps = true;
}
