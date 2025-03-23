<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PaymentComment extends Model
{
                 //Table Name
    protected $table = 'payment_comment';

    //primary key
    public $primaryKey = 'payment_comment_id';

    //TImestamps
    public $timestamps = true;


  


}
