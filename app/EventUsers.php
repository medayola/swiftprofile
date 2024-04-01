<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EventUsers extends Model
{
    //Table Name
    protected $table = 'event_users';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;
}