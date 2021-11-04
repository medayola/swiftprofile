<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
                //Table Name
    protected $table = 'category';

    //primary key
    public $primaryKey = 'category_id';

    //TImestamps
    public $timestamps = true;


    public function cat_details()
    {
        return $this->hasMany('App\OrderDetails', 'detail_cat_id' ,'category_id');
    }


}
