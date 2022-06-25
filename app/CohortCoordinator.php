<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CohortCoordinator extends Model
{
                   //Table Name
    protected $table = 'cohort_coordinators';

    //primary key
    public $primaryKey = 'cohort_coordinator_id';

    //TImestamps
    public $timestamps = true;


 public function admin()
    {
        return $this->hasOne('App\Admin', 'id' ,'admin_id');
    }

      public function cohort()
    {
        return $this->hasOne('App\Calender', 'calender_id','cohort_id');
    }

      public function others()
    {
        return $this->hasMany('App\CohortCoordinator', 'cohort_id','cohort_id');
    }


}
