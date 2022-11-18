<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PaymentReminder extends Model
{
    //Table Name
    protected $table = 'payment_reminder';

    //primary key
    public $primaryKey = 'payment_reminder_id';

    //TImestamps
    public $timestamps = true;



    public function admin()
    {
        return $this->hasOne('App\Admin', 'id', 'by');
    }

    public function details()
    {
        return $this->hasMany('App\PaymentReminderDetails', 'p_r_id', 'payment_reminder_id');
    }
}