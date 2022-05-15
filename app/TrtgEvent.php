<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TrtgEvent extends Model
{
                  //Table Name
    protected $table = 'trtg_event';

    //primary key
    public $primaryKey = 'trtg_event_id';

    //TImestamps
    public $timestamps = true;
}
