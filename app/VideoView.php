<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class VideoView extends Model
{
    protected $table = 'video_view';

    //primary key
    public $primaryKey = 'video_view_id';

    //TImestamps
    public $timestamps = true;
}
