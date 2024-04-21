<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SpaceMember extends Model
{
    //Table Name
    protected $table = 'space_members';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;
}