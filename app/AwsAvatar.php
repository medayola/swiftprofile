<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AwsAvatar extends Model
{
    protected $table = 'aws_avatars';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;
}