<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AltVideoAccess extends Model
{
        //Table Name
    protected $table = 'alt_video_access';

    //primary key
    public $primaryKey = 'alt_video_access_id';

    //TImestamps
    public $timestamps = true;
}
