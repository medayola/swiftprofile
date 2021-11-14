<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Icons extends Model
{
              //Table Name
    protected $table = 'icons';

    //primary key
    public $primaryKey = 'icon_id';

    //TImestamps
    public $timestamps = true;
}
