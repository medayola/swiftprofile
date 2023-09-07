<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cert extends Model
{
    //Table Name
    protected $table = 'certs';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;
}