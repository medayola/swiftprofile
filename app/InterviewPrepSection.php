<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InterviewPrepSection extends Model
{
    //Table Name
    protected $table = 'interviewprep_sections';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;


    public function package()
    {
        return $this->hasOne('App\Packages', 'package_id', 'package_id');
    }

    public function questions()
    {
        return $this->hasMany('App\InterviewPrepQuestions', 'section_id', 'id');
    }

    ///
}
