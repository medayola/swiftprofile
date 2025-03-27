<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InterviewPrepQuestions extends Model
{
    //Table Name
    protected $table = 'interviewprep_questions';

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

    public function answers()
    {
        return $this->hasMany('App\InterviewPrepAnswer', 'question_id', 'id');
    }


    //
}
