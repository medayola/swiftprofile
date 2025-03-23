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


    public function comp()
    {
        return $this->hasMany('App\JobCompany', 'cat_id', 'job_category_id');
    }

    public function jobs()
    {
        return $this->hasMany('App\JobPost', 'job_cat_id', 'job_category_id');
    }
}