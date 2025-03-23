<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CalenderTime extends Model
{
                   //Table Name
    protected $table = 'calender_time';

    //primary key
    public $primaryKey = 'calender_time_id';

    //TImestamps
    public $timestamps = true;
}
