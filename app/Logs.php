<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Logs extends Model
{
    protected $table = 'logs';

    //primary key
    public $primaryKey = 'log_id';

    //TImestamps
    public $timestamps = true;

    public function admin()
    {
        return $this->hasOne('App\Admin', 'id', 'user_id');
    }
}