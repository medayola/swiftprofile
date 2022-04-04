<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
                //Table Name
    protected $table = 'badge';

    //primary key
    public $primaryKey = 'badge_id';

    //TImestamps
    public $timestamps = true;
}
