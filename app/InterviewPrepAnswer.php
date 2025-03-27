<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InterviewPrepAnswer extends Model
{
    //Table Name
    protected $table = 'interviewprep_answers';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;


    public function package()
    {
        return $this->hasOne('App\Packages', 'package_id', 'package_id');
    }


    public function section()
    {
        return $this->hasOne('App\InterviewPrepSection', 'id', 'section_id');
    }

    public function question()
    {
        return $this->hasOne('App\InterviewPrepQuestions', 'id', 'question_id');
    }
}
