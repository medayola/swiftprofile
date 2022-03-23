<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
                 //Table Name
    protected $table = 'company';

    //primary key
    public $primaryKey = 'company_id';

    //TImestamps
    public $timestamps = true;


     public function assigned()
    {
        return $this->hasMany('App\CompanyAssign', 'assigned_company_id' ,'company_id');
    }
}
