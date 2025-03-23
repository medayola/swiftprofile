<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Events extends Model
{
    //Table Name
    protected $table = 'events';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;

    public function views()
    {
        return $this->hasMany('App\EventViews', 'event_id', 'id');
    }

    public function regs()
    {
        return $this->hasMany('App\EventUsers', 'event_id', 'id');
    }

    public function comments()
    {
        return $this->hasMany('App\EventComments', 'event_id', 'id');
    }


    public function speakers()
    {
        return $this->hasMany('App\EventSpeaker', 'event_id', 'id');
    }
}