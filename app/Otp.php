<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Otp extends Model
{
    protected $table = 'otp';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;
}