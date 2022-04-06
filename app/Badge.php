<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
                //Table Name
    protected $table = 'badge';

    //primary key
    public $primaryKey = 'badge_id';

    //TImestamps
    public $timestamps = true;




  public function by()
    {
        return $this->hasOne('App\Admin', 'id' ,'by');
    }

     public function user()
    {
        return $this->hasOne('App\User', 'id' ,'badge_user_id');
    }











}
