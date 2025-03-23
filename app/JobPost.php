<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class JobPost extends Model
{
    protected $table = 'job_post';

    //primary key
    public $primaryKey = 'job_post_id';

    //TImestamps
    public $timestamps = true;

    public function cat()
    {
        return $this->hasOne('App\JobCategory', 'job_category_id', 'job_cat_id');
    }

    public function com()
    {
        return $this->hasOne('App\JobCompany', 'job_company_id', 'job_comp_id');
    }

    public function admin()
    {
        return $this->hasOne('App\Admin', 'id', 'admin_id');
    }


    public function applys()
    {
        return $this->hasMany('App\JobPostApply', 'job_id', 'job_post_id');
    }
}