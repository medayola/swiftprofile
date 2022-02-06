<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Placement extends Model
{
          //Table Name
    protected $table = 'placement';

    //primary key
    public $primaryKey = 'placement_id';

    //TImestamps
    public $timestamps = true;
}
