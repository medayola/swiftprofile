<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class JobPostApply extends Model
{
    protected $table = 'job_post_apply';

    //primary key
    public $primaryKey = 'job_post_apply_id';

    //TImestamps
    public $timestamps = true;

    public function cat()
    {
        return $this->hasOne('App\JobCategory', 'job_category_id', 'cat_id');
    }

    public function com()
    {
        return $this->hasOne('App\JobCompany', 'job_company_id', 'com_id');
    }

    public function job()
    {
        return $this->hasOne('App\JobPost', 'job_post_id', 'job_id');
    }

    public function user()
    {
        return $this->hasOne('App\User', 'id', 'user_id');
    }

    public function records()
    {
        return $this->hasMany('App\Orders', 'order_user_id', 'user_id');
    }
}