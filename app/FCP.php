<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FCP extends Model
{
                 //Table Name
    protected $table = 'facilitator_cohort_payment';

    //primary key
    public $primaryKey = 'f_c_p_id';

    //TImestamps
    public $timestamps = true;



    public function facilitator()
    {
        return $this->hasOne('App\Facilitator', 'id','facilitator_id');
    }


     public function cohort()
    {
        return $this->hasOne('App\Calender', 'calender_id','cohort_id');
    }

     public function assigned_cohort()
    {
        return $this->hasOne('App\FCA', 'f_c_a_id','f_c_a_id');
    }


}
