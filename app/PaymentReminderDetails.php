<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PaymentReminderDetails extends Model
{
    //Table Name
    protected $table = 'payment_reminder_details';

    //primary key
    //public $primaryKey = 'payment_comment_id';

    //TImestamps
    public $timestamps = false;
}