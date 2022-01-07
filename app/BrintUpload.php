<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BrintUpload extends Model
{
                 //Table Name
    protected $table = 'brint_uploads';

    //primary key
    public $primaryKey = 'brint_upload_id';

    //TImestamps
    public $timestamps = true;
}
