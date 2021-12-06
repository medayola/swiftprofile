<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BrintAccess extends Model
{
      //Table Name
    protected $table = 'brint_access';

    //primary key
    public $primaryKey = 'brint_access_id';

    //TImestamps
    public $timestamps = true;
}
