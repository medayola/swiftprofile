<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EventViews extends Model
{
    //

    //Table Name
    protected $table = 'event_views';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;
}