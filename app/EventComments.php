<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EventComments extends Model
{//Table Name
    protected $table = 'event_comments';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;
}