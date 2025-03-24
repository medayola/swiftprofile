<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InterviewPrepTags extends Model
{
    //Table Name
    protected $table = 'interviewprep_tags';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;
}
