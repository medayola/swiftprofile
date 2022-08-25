<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Transactions extends Model
{
      protected $table = 'transactions';

    //primary key
    public $primaryKey = 'transaction_id';

    //TImestamps
    public $timestamps = true;


        public function comment()
    {
        return $this->hasOne('App\PaymentComment', 'payment_id' ,'ref_id');
    }
    
}
