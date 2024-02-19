<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    protected $table = 'resumes';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;
}