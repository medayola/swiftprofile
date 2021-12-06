<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Packages extends Model
{
             //Table Name
    protected $table = 'packages';

    //primary key
    public $primaryKey = 'package_id';

    //TImestamps
    public $timestamps = true;




  public function usercart()
    {
        return $this->hasMany('App\Cart', 'cart_p_id');
    }


   










}
