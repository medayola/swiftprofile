<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SingleAccess extends Model
{
          //Table Name
    protected $table = 'single_access';

    //primary key
    public $primaryKey = 'single_access_id';

    //TImestamps
    public $timestamps = true;
}
