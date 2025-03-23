<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SurveyForm extends Model
{
                    //Table Name
    protected $table = 'survey_form';

    //primary key
    public $primaryKey = 'survey_form_id';

    //TImestamps
    public $timestamps = true;
}
