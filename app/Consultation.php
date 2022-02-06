<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    
    //Table Name
    protected $table = 'consultation';

    //primary key
    public $primaryKey = 'consultation_id';

    //TImestamps
    public $timestamps = true;

    
}
