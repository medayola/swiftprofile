<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class JobCategory extends Model
{
     protected $table = 'job_category';

    //primary key
    public $primaryKey = 'job_category_id';

    //TImestamps
    public $timestamps = true;

}
