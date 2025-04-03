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




  public function badges()
  {
    return $this->hasMany('App\Badge', 'badge_p_id');
  }



  public function usercart()
  {
    return $this->hasMany('App\Cart', 'cart_p_id');
  }


  public function cohort()
  {
    return $this->hasMany('App\Calender', 'c_p_id', 'package_id');
  }

  public function orderedby()
  {
    return $this->hasMany('App\OrderDetails', 'detail_p_id', 'package_id');
  }


  public function total_videos()
  {
    return $this->hasMany('App\BrintVideo', 'b_v_p_id', 'package_id');
  }

  public function category()
  {
    return $this->hasOne('App\Category', 'category_id', 'p_cat_id');
  }


  public function cart()
  {
    return $this->hasOne('App\Cart', 'cart_p_id', 'package_id');
  }

  public function author()
  {
    return $this->hasOne('App\FCA', 'package_id', 'package_id');
  }


  public function subscribers()
  {
    return $this->hasMany('App\OrderDetails', 'detail_p_id', 'package_id');
  }



  public function pendingFreeRegs()
  {
    return $this->hasMany('App\FreeBrint', 'package_id') // Foreign key on the FreeBrint table
      ->where('status', 'PENDING'); // Condition applied
  }


  public function approvedFreeRegs()
  {
    return $this->hasMany('App\FreeBrint', 'package_id') // Foreign key on the FreeBrint table
      ->where('status', 'APPROVED'); // Condition applied
  }


  public function declinedFreeRegs()
  {
    return $this->hasMany('App\FreeBrint', 'package_id') // Foreign key on the FreeBrint table
      ->where('status', 'DECLINED'); // Condition applied
  }


  public function freeRegs()
  {
    return $this->hasMany('App\FreeBrint', 'package_id');
  }



  public function interviewprep()
  {
    return $this->hasOne('App\InterviewPrepCourse', 'package_id', 'package_id');
  }




  //
}
