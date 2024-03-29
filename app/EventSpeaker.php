<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EventSpeaker extends Model
{
    //Table Name
    protected $table = 'event_speakers';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;
}