<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CompanyAssign extends Model
{
                   //Table Name
    protected $table = 'company_assign';

    //primary key
    public $primaryKey = 'company_assign_id';

    //TImestamps
    public $timestamps = true;
}
