<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class JobCompany extends Model
{
    protected $table = 'job_company';

    //primary key
    public $primaryKey = 'job_company_id';

    //TImestamps
    public $timestamps = true;

    public function cat()
    {
        return $this->hasOne('App\JobCategory', 'job_category_id', 'cat_id');
    }

    public function jobs()
    {
        return $this->hasMany('App\JobPost', 'job_comp_id', 'job_company_id');
    }
}