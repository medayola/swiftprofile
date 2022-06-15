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
}
