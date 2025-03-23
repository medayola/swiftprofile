<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AdminUploadFile extends Model
{
             //Table Name
    protected $table = 'admin_upload_file';

    //primary key
    public $primaryKey = 'admin_upload_file_id';

    //TImestamps
    public $timestamps = true;
}
