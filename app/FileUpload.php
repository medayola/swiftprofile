<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FileUpload extends Model
{
              //Table Name
    protected $table = 'file_upload';

    //primary key
    public $primaryKey = 'file_upload_id';

    //TImestamps
    public $timestamps = true;
}
