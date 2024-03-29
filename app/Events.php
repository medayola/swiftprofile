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
}