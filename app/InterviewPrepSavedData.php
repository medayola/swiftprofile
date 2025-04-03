<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InterviewPrepSavedData extends Model
{
    //Table Name
    protected $table = 'interviewprep_saved_data';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;
}
