<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PlacementFileUpload extends Model
{
            //Table Name
    protected $table = 'placement_file_upload';

    //primary key
    public $primaryKey = 'placement_file_upload_id';

    //TImestamps
    public $timestamps = true;
}
